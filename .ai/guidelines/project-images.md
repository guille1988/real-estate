# Project Image Rules

## Photos of a property

- Every photo is stored in two versions, one per case of `ImageQualityEnum`: `images/{property uuid}/{photo uuid}/low_quality.webp` and `high_quality.jpeg`. The path is never stored: `Image::getFilePath($quality)` builds it from the two uuids and the format the photo was stored in.
- `config/images.php` gives each quality its format, its width (a photo is never enlarged) and its quality. The format applies only to the photos stored from then on: each photo keeps the format of each version in `low_quality_format` and `high_quality_format`, so changing the configuration breaks none of them.
- The low quality is for the places that show many photos at once: listings, cards, the thumbnails of the gallery and the photos in the tables of the panel. The high quality is for a photo that fills the screen: the main photo of the gallery, the preview that enlarges a photo, and the `og:image` shared on social networks (a JPEG, which every network shows). There are these two versions and no other.
- The recipe of a version (orient, scale, quality, format) lives in `ImageQualityEnum::encode($image, $format)`, and every conversion goes through it.
- The upload of the panel writes both versions right away, inside its transaction, with the formats of the configuration.
- `ConvertImageJob::dispatch($image, $lowQualityFormat, $highQualityFormat)` stores again the versions of a photo of the application in the formats it is given, and leaves as it is a version given `null`. It writes the new file, points the record to it and only then deletes the old one. `php artisan format:images` sends one for every photo stored in a format the configuration no longer asks for, with `null` for the version already in it.
- A property without a default photo shows `AssetEnum::PropertyPlaceholder`, which has one version only.

## Thumbnails

- The thumbnails of the team, the testimonials and the users are always shown small, so they are kept in one version, with the low quality recipe. Having one version, a thumbnail has no folder of its own: it is a file at the root of the disk of its model (`team/david_brown.webp`, `users/{40 random characters}.webp`), and its column stores the file name with its extension. A new thumbnail gets a new name, so its url changes and no browser keeps showing the old one.

## Photos of the seeders

- The photos of the seeders are kept in git already converted, so seeding only copies them: a photo of a property is a folder with one file per quality (`seeders/images/houses/bariloche_lake/1/`), a thumbnail a single file (`seeders/team/david_brown.webp`). `seeders/filler/three_pigs_house/` is the photo of every made-up property.
- A new photo is dropped as it comes (`seeders/images/houses/bariloche_lake/34.jpeg`); `php artisan format:seeder-images`, which `make al` runs first, converts it into its folder and deletes it. These files have no record, so the command converts them itself with `encode()`, right away, because the seeders that run next copy what it writes.

## Fixed images of the site

- The logo, the photos of the pages and the placeholders of a property and of a user live in the `assets` disk, in `images.default_format`, with one version only.
- Each one is a case of `App\Enums\AssetEnum`, whose value is the name of its file, and no other file writes that name. One image is asked for with `AssetEnum::Logo->getUrl()`; the images of a page with `AssetEnum::getUrls(AssetEnum::Office, AssetEnum::Team)`, which gives each url under the name of its file, the name the page reads it by.
- A model that shows one asks for it from its own method, so the code that has the model never names the case: `$property->getDefaultImageUrl()` gives `AssetEnum::PropertyPlaceholder` when the property has no default photo, `$user->getThumbnail()` gives `AssetEnum::UserPlaceholder`.
- A new fixed image is a file in `storage/app/public/assets/` and a case. `tests/Unit/Enums/AssetEnumTest.php` fails when a file has no case or a case has no file.
