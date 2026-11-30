<?php

/**
 * Fetch the contents of a URL with cURL
 *
 * @param string $url The URL to fetch
 * @param string $userAgent The user agent to use
 * @param string|null $githubToken Optional GitHub token for authenticated requests
 * @return string|false The contents of the URL
 */
function curlGetContents($url, $userAgent, $githubToken = null)
{
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_AUTOREFERER, true);
    curl_setopt($ch, CURLOPT_HEADER, false);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_VERBOSE, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
    curl_setopt($ch, CURLOPT_USERAGENT, $userAgent);
    if ($githubToken) {
        curl_setopt($ch, CURLOPT_HTTPHEADER, ["Authorization: token $githubToken"]);
    }
    return curl_exec($ch);
}

/**
 * Normalize GitHub contents API or cached entries to a list of image files.
 *
 * @param mixed $decodedResponse The decoded GitHub API response
 * @return array<int, array{name: string, size: int|null, download_url: string}> The valid image entries
 */
function parseImageEntries($decodedResponse)
{
    if (!is_array($decodedResponse) || array_is_list($decodedResponse) === false) {
        return [];
    }

    $validEntries = array_filter($decodedResponse, function ($entry) {
        return is_array($entry)
            && (!array_key_exists("type", $entry) || $entry["type"] === "file")
            && is_string($entry["name"] ?? null)
            && $entry["name"] !== ""
            && is_string($entry["download_url"] ?? null)
            && $entry["download_url"] !== "";
    });

    return array_values(array_map(function ($entry) {
        return [
            "name" => $entry["name"],
            "download_url" => $entry["download_url"],
        ];
    }, $validEntries));
}

/**
 * Extract the author and title encoded in an image filename.
 *
 * @param string $filename The image filename
 * @return array{author: string, title: string} The decoded author and title
 */
function parseImageFilename($filename)
{
    $name = pathinfo($filename, PATHINFO_FILENAME);
    $separator = null;

    for ($i = 0, $length = strlen($name); $i < $length; $i += ($name[$i] === "-" && ($name[$i + 1] ?? null) === "-" ? 2 : 1)) {
        if ($name[$i] === "-" && ($name[$i + 1] ?? null) !== "-") {
            $separator = $i;
            break;
        }
    }

    if ($separator === null) {
        $author = "unknown";
        $title = $name;
    } else {
        $author = substr($name, 0, $separator);
        $title = substr($name, $separator + 1);
    }

    $decode = function ($value, $isTitle = false) {
        $value = str_replace(["--", "_"], ["-", " "], $value);
        $value = ucwords($value, " \t\r\n\f\v-");

        if (!$isTitle) {
            return $value;
        }

        $connectors = ["a", "an", "and", "as", "at", "but", "by", "for", "from", "if", "in", "into", "nor", "of", "off", "on", "onto", "or", "out", "over", "per", "so", "the", "to", "up", "upon", "via", "with", "yet"];
        $parts = preg_split("/([ -])/", $value, -1, PREG_SPLIT_DELIM_CAPTURE);
        $firstWord = true;

        foreach ($parts as &$part) {
            if ($part === " " || $part === "-") {
                continue;
            }

            if (!$firstWord && in_array(strtolower($part), $connectors, true)) {
                $part = strtolower($part);
            }
            $firstWord = false;
        }

        return implode("", $parts);
    };

    return [
        "author" => $decode($author),
        "title" => $decode($title, true),
    ];
}

/**
 * Build the gallery payload used by the page.
 *
 * @param array<int, array<string, mixed>> $images The valid image entries
 * @param string $imgproxyPrefix The thumbnail URL prefix
 * @return array<int, array<string, string>> The image data for rendering
 */
function buildGalleryImages($images, $imgproxyPrefix)
{
    return array_map(function ($image) use ($imgproxyPrefix) {
        $name = $image["name"];
        $metadata = parseImageFilename($name);

        return [
            "name" => $name,
            "author" => $metadata["author"],
            "title" => $metadata["title"],
            "description" => "'" . $metadata["title"] . "' by " . $metadata["author"],
            "full" => $image["download_url"],
            "thumbnail" => $imgproxyPrefix . rawurlencode($name),
        ];
    }, $images);
}

/**
 * Redirect to an image.
 *
 * @param string $url The image URL
 */
function displayImage($url)
{
    header("Access-Control-Allow-Origin: *");
    header("Location: $url");
    exit;
}

/**
 * Return random images as JSON
 *
 * @param array<int, array<string, string>> $images The list of images
 */
function returnRandomImagesAsJson($images)
{
    header("Access-Control-Allow-Origin: *");
    header("Content-Type: application/json; charset=utf-8");

    if (empty($images)) {
        http_response_code(500);
        echo json_encode(["error" => "No wallpapers are available."]);
        exit;
    }

    $count_parameter = $_GET['count'] ?? '1';
    $count = is_string($count_parameter) ? filter_var($count_parameter, FILTER_VALIDATE_INT) : false;
    if ($count === false || $count < 1) {
        $count = 1;
    }
    $count = min($count, count($images));

    $random_images = $images;
    shuffle($random_images);
    $wallpapers = array_map(function ($image) {
        $metadata = parseImageFilename($image["name"]);

        return [
            "filename" => $image["name"],
            "author" => $metadata["author"],
            "title" => $metadata["title"],
            "source_url" => $image["download_url"],
        ];
    }, array_slice($random_images, 0, $count));

    echo json_encode(["wallpapers" => $wallpapers], JSON_UNESCAPED_SLASHES);
    exit;
}

function updateImagesJson($githubToken = null)
{
    $REPO = "DenverCoder1/minimalistic-wallpaper-collection";
    $IMAGES_DIRECTORY = "images";

    // API url to get a listing of images in the directory on GitHub
    $GITHUB_API_URL = "https://api.github.com/repos/$REPO/contents/$IMAGES_DIRECTORY/";

    // fetch the list of images from the GitHub API
    $images_response = curlGetContents($GITHUB_API_URL, "Minimalistic Wallpaper Collection (update-images-json.php)", $githubToken);

    $decodedResponse = json_decode($images_response, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        exit("Error: images could not be parsed from GitHub API: " . print_r($images_response, true));
    }
    if (!is_array($decodedResponse) || array_is_list($decodedResponse) === false) {
        exit("Error: unexpected response from GitHub API: " . print_r($images_response, true));
    }

    $images = parseImageEntries($decodedResponse);

    // write the images to a local JSON file
    file_put_contents(__DIR__ . '/generated/images.json', json_encode($images, JSON_PRETTY_PRINT));

    echo "Successfully updated generated/images.json with " . count($images) . " entries.\n";
}
