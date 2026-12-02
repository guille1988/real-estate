---
paths:
    - 'tests/Browser/**'
---

# Browser

- Tests that drive a real Chromium (`pestphp/pest-plugin-browser`, Playwright) live in `tests/Browser`, outside the suites of `phpunit.xml`, so `composer test` never runs them. They run with `composer test:browser`, against the build (`npm run build` first).
- A browser test is written only for what no other test can check: a whole flow through the screen, what the page shows after a request, the back button. Rules, permissions and validation stay in Feature tests.
- `SmokeTest` opens every page without JavaScript errors or console messages, drawn first by the server of SSR, which `make test-browser` starts (`tests/Pest.php`): each page shows it was drawn there (`#app[data-server-rendered]`), and one the server cannot draw shows the error instead (`throw_on_error`), where production would let the browser draw it in silence. The other browser tests run without SSR, so Vue has the page before they click. `AccessibilityTest` checks every page with axe (critical and serious issues), and `ResponsiveTest` checks that no page is wider than the screen of a phone. A new page is added to the three.
- Before reading the database, the test asserts something on the page that only the server's answer puts there (its toast, the page it moves to); the assertions wait on their own. Never `wait()` for the database.
- Elements are found by their `id`, their label text or an attribute (`button[aria-label="Next image"]`). A control without visible text has an `aria-label` or an `sr-only` text, which is what the accessibility check asks for anyway.
- The browser of the tests dismisses every native `confirm()`: a test that confirms answers it first with `$page->script('window.confirm = () => true')`. A test never presses a button that opens the file picker; it attaches the file to the input instead.
- The plugin's server keeps a nested file name such as `images[0][file]` flat, so an upload of a form with several files is tested in a Feature test, not in the browser.
- Run the browser suite several times in a row before leaving a new test: one that passes once by timing fails later. `tests/Browser/Screenshots` holds the picture of a failure and stays out of git.
- `assertNoSmoke()` does not count a photo that failed to load. `PhotosTest` checks that every photo of the pages that show photos loads; a page that shows a new kind of photo is added to it.
- Inertia sends the page as JSON, where the plugin cannot rewrite the host of the application to its own server, so `tests/Pest.php` gives the local disks a URL without host in the browser tests: the browser asks the server of the test for each photo, which reads it through `public/storage`. The photos of the pages come from the `assets` disk, kept in git, and a test that shows a photo of a property copies the files of that photo itself, so CI only links the storage before the browser tests.
