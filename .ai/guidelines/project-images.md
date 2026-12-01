# Project Image Rules

## Photos of a property

- Every photo is stored in two versions, one per case of `ImageQualityEnum`: `images/{property uuid}/{photo uuid}/low_quality.webp` and `high_quality.jpeg`. The path is never stored: `Image::getFilePath($quality)` builds it from the two uuids and the format the photo was stored in.
- `config/images.php` gives each quality its format, its width (a photo is never enlarged) and its quality. The format applies only to the photos stored from then on: each photo keeps the format of each version in `low_quality_format` and `high_quality_format`, so changing the configuration breaks none of them.
- The low quality is for the places that show many photos at once: listings, cards, the thumbnails of the gallery and the photos in the tables of the panel. The high quality is for a photo that fills the screen: the main photo of the gallery, the preview that enlarges a photo, and the `og:image` shared on social networks (a JPEG, which every network shows). There are these two versions and no other.
- The recipe of a version (orient, scale, quality, format) lives in `ImageQualityEnum::encode($image, $format)`, and every conversion goes through it.
- The upload of the panel writes both versions right away, inside its transaction, with the formats of the configuration.
- `ConvertImageJob::dispatch($image, $lowQualityFormat, $highQualityFormat)` stores again the versions of a photo of the application in the formats it is given, and leaves as it is a version given `null`. It writes the new file, points the record to it and only then deletes the old one. `php artisan format:images` sends one for every photo stored in a format the configuration no longer asks for, with `null` for the version already in it.
- A property without a default photo has no url (`getDefaultImageUrl()` gives `null`): the frontend draws in its place `components/shared/properties/NoPhoto.vue`, a box in the colors of the appearance that says so in the language of the page, which no image could do. Shared on a social network, such a property shows the image of the site, `AssetEnum::Logo`.

## Thumbnails

- The thumbnails of the users are always shown small, so they are kept in one version, with the low quality recipe. Having one version, a thumbnail has no folder of its own: it is a file at the root of the `users` disk (`users/{40 random characters}.webp`), and its column stores the file name with its extension. A new thumbnail gets a new name, so its url changes and no browser keeps showing the old one.

## Photos of the seeders

- The photos of the seeders are kept in git already converted, so seeding only copies them: a photo of a property is a folder with one file per quality (`seeders/images/houses/bariloche_lake/1/`). `seeders/filler/three_pigs_house/` is the photo of every made-up property.
- A new photo is dropped as it comes (`seeders/images/houses/bariloche_lake/34.jpeg`); `php artisan format:seeder-images`, which `make al` runs first, converts it into its folder and deletes it. These files have no record, so the command converts them itself with `encode()`, right away, because the seeders that run next copy what it writes.

## Fixed images of the site

- The logo the pages show is drawn in SVG by `components/icons/RealEstateIcon.vue`, with no background, so it fits the light and the dark appearance. The JPEG of `AssetEnum::Logo` is only the `og:image` a social network shows, because none of them takes an SVG.
- The logo of the `og:image`, the photos of the pages, the placeholder of a user, and the photos of the people the site lists (the team, the testimonials) live in the `assets` disk, in `images.default_format`, with one version only.
- Each one is a case of `App\Enums\AssetEnum`, whose value is the name of its file, and no other file writes that name. One image is asked for with `AssetEnum::Logo->getUrl()`; several with `AssetEnum::getUrls(AssetEnum::Office, AssetEnum::Team)`, which gives each url under the name of its file, the name the page reads it by. Which images a page shows is said by the page itself: `PageEnum::getAssetUrls()` lists them for each page, and its controller hands them as `'assets' => PageEnum::Contact->getAssetUrls(...)`.
- The photo of a person of the team or of the testimonials is named after the key `lang/` gives that person (`max_mitchell`), and `PeopleGroupEnum::Team->getPhotoUrls()` gives the photo of every person the group lists, under that key; the page reads it by the key in camelCase. `AssetEnum` is the only place that builds the url of a fixed image; `PeopleGroupEnum` only knows who belongs to each group and asks `AssetEnum` for each photo.
- The urls of the fixed images are not cached: building them is cheaper than reading them back from Redis (measured: 26 µs against 75 µs).
- A model that shows one asks for it from its own method, so the code that has the model never names the case: `$user->getThumbnail()` gives `AssetEnum::UserPlaceholder` when the user has no photo.
- A new fixed image is a file in `storage/app/public/assets/` and a case. `tests/Unit/Enums/AssetEnumTest.php` fails when a file has no case or a case has no file.
