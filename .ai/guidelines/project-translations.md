# Project Translation Rules

## Languages and texts

- The application speaks English, Spanish, French and Italian, the cases of `App\Enums\LocaleEnum`, like seller-forge. Every text the user reads lives in `lang/<language>/<group>.php`, in the four languages, with the same keys in the same order, the same `:placeholders` and none empty. A group is named with one word (`admin`, `contact`, `property`), because the frontend names nothing in snake_case.
- A text is written once. A text that more than one section uses in the same role (the same component, the same button, the same label) lives in `shared.php` and every section reads it from there (`shared.actions.save`, `shared.filters.yes`); it is never copied into the file of each section. A text that only happens to say the same as another, but could change on its own, keeps its own key.
- Spanish is Rioplatense with voseo ("Explorá", "Guardá"), French uses "vous" and Italian "tu". Proper names, the brand, emails, phones, urls, street addresses and years are written the same in the four. The brand is `config('app.name')`, "Real Estate", always with both capitals; the trade itself ("the real estate market") stays in lowercase. The frontend never writes it: it takes it from `lib/appName.ts`, the only file that reads `VITE_APP_NAME`. `tests/Architecture/TranslationsTest.php` fails when a text or a component writes the brand any other way, or a component writes it or reads it on its own.
- `php artisan lang:export` copies every group to `resources/js/lang/<language>.json`, which git does not keep. Vite runs it when it builds and whenever a file of `lang/` changes, and `make al` runs it with Wayfinder.
- The frontend writes a text with `t('group.key', { placeholder: value })` from `resources/js/lib/translations.ts`; `TranslationKeyType` makes TypeScript refuse a key that does not exist. A label of an enum the frontend shows is a key in a list of `resources/js/lib` (`officeLocationTypes`, `locales`), never the value of the enum turned into words.
- The backend writes a text with `__('group.key')`; `TranslationTypeExtension` (PHPStan) reads the key in `lang/en` and types it `non-empty-string`. An enum that the frontend receives as an option gives its label from `title()`, translated there. A form gets its messages from Laravel's `validation.php`: the name of every field is in its `attributes`, and the messages of a list (`:ordinal-position`) in `custom`.
- `tests/Architecture/TranslationsTest.php` fails when a language lacks a key or has one more, a placeholder differs, a text is empty, the backend asks for a key that does not exist or a key is used by nothing.

## The language of each visitor

- The public site and the panel keep a language each, picked from `components/shared/locale/LocaleSwitcher.vue`: the site keeps it in the cookie `preferredLocale` (not encrypted, so the 404 of an address with no route reads it too), the panel in `users.locale`. Until one is picked, the language is the browser's, and English when the browser asks for none of the four. `App\Actions\GetLocale` decides it and `HandlePreferencesMiddleware` applies it to the request and shares it as the prop `locale`.
- The numbers follow the language, so the validator writes the position of an item of a list in it. The prices are the exception: they are dollars, written the American way in every language (`locale: LocaleEnum::English->value`).
- A cached value that holds translated text carries the language in its key (`"property_{$property->uuid}_$locale"`), so a visitor never sees the language of the one before.

## Content of the site

- The team, the clients, the testimonials, the frequently asked questions and the offices are fixed text of the site, so they have no model: each one is a group of `lang/` that holds all of it, translated where it is text. The frontend reads it whole with `content('offices')`, and a list of `resources/js/lib` decides what a tab shows (`officeLocationTypes`).
- The photo of a person of the team or of the testimonials is a case of `AssetEnum` named after the key of that person in `lang/` (see the image rules).
