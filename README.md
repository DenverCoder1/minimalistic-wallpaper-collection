# Minimalistic Wallpaper Collection

[![images](https://custom-icon-badges.demolab.com/github/directory-file-count/DenverCoder1/Minimalistic-Wallpaper-Collection/images?label=images&logo=image&style=for-the-badge&date=2026-12-01)](https://github.com/DenverCoder1/Minimalistic-Wallpaper-Collection/tree/main/images)
[![license](https://custom-icon-badges.demolab.com/github/license/denvercoder1/custom-icon-badges?logo=file-badge&logoColor=white&label=code+license&color=success&style=for-the-badge&date=2026-12-01)](https://github.com/DenverCoder1/Minimalistic-Wallpaper-Collection/blob/main/LICENSE)
[![discord](https://custom-icon-badges.demolab.com/discord/819650821314052106?color=7289DA&logo=comments&label=discord&logoColor=white&style=for-the-badge&date=2026-12-01)](https://discord.gg/fPrdqh3Zfu)

This is my collection of minimalistic, flat art, and colorful, digital nature wallpapers.

**Disclaimer:** I do not claim ownership of the wallpapers appearing in this repository. Most of these wallpapers were found on [Reddit](https://www.reddit.com/r/wallpaper/), DeviantArt, or Artstation. If you find images in this repository owned by you and are of limited use, please let me know and I will remove them.

## Wallpapers

To view a gallery of all 300+ wallpapers, [click here](https://minimalistic-wallpaper.demolab.com/)!

[![screenshot](https://user-images.githubusercontent.com/20955511/186479660-475532e8-427d-4df1-a19d-7f94090805b1.png)](https://minimalistic-wallpaper.demolab.com/)

## Using as Laptop Wallpapers

To use these wallpapers on your laptop, you may clone this repository and set the `images` directory as the wallpaper source in your computer's display or wallpaper settings. Enable a slideshow or rotation option there if you want your wallpaper to change automatically.

## API

The website also includes a random wallpaper API, so you can request random wallpapers from the collection using a web request. This API can be used for setting daily wallpapers on a mobile device by combining it with an app such as IFTTT or from any other automation tool that supports web requests.

To use the API, simply make a request to:

```url
https://minimalistic-wallpaper.demolab.com/?random
```

| Parameter | Type | Description |
| --- | --- | --- |
| `random` | Any | Selects a random wallpaper. You can vary its value (for example, `?random=1`, `?random={{UUID}}`) to avoid caching. |
| `response` | String | Response format: `redirect` (default) redirects to the wallpaper; `json` returns wallpaper details as JSON. |
| `count` | Integer | Number of wallpapers to return when `response=json`. Defaults to `1`; there is no fixed upper limit. |

By default, the API redirects to the selected wallpaper hosted on GitHub. To receive a JSON response instead, set `response=json`:

```md
https://minimalistic-wallpaper.demolab.com/?random&response=json
```

The JSON response always contains a `wallpapers` array, including when it has only one wallpaper. Each entry includes the filename, author, title, and source URL:

```json
{
  "wallpapers": [
    {
      "filename": "alena_aenami-any_minute_now.jpg",
      "author": "Alena Aenami",
      "title": "Any Minute Now",
      "source_url": "https://raw.githubusercontent.com/DenverCoder1/minimalistic-wallpaper-collection/main/images/alena_aenami-any_minute_now.jpg"
    }
  ]
}
```

Use the optional `count` parameter with `response=json` to request multiple wallpapers. It defaults to `1` and has no fixed upper limit; if fewer wallpapers are available than requested, all available wallpapers are returned.

> **Note**
> The `redirect` parameter is deprecated and ignored.

## Projectivity Plugin

[Click here](https://github.com/DenverCoder1/projectivity-plugin-minimalistic-wallpaper) for the Android TV Projectivity Plugin for Minimalistic Wallpaper that uses this API.

<a href="https://github.com/DenverCoder1/projectivity-plugin-minimalistic-wallpaper"><img width="160" alt="image" src="https://github.com/user-attachments/assets/1ada9a2b-ac6f-4182-bf28-ee61c8106897" /></a>

## Contributing

All images appearing in the images directory contain the author (sometimes this is the original artist, for others, this is a Reddit user who shared the image or a website the image was found on in cases where the original artist is unknown) and the title or description of the wallpaper.

- If the artist is not properly attributed, feel free to open an issue or pull request for renaming the files to give the author the correct attribution
- New wallpapers may be suggested by opening a pull request, but as this is a personal wallpaper collection, it is up to my discretion whether or not the wallpaper will be accepted
- If you are able to find or create higher resoluion versions of the existing wallpapers, feel free to do so and open a PR. Images should be at least 1920x1080, the preferrable size is 3840x2160, larger than this is not necessary. Note that a resized image is not considered higher resolution, however, an image upscaled using an AI image restoration model can be used if the output is not pixelated or blurry.
- Issues and pull requests regarding improvements to the website or API are welcome

### Filename Format

The filename for each wallpaper should follow this structure to ensure consistency and proper attribution.

```text
author_name-full_title.ext
```

Replace spaces in the author name and title with underscores, and use a single hyphen to separate the author from the title. To include a hyphen within either the author name or title, write it as two consecutive hyphens.

Examples:

- Alena Aenami's "Any Minute Now" → `alena_aenami-any_minute_now.jpg`
- vorgbardo's "1960s Sci-Fi Planet" → `vorgbardo-1960s_sci--fi_planet.jpg`
