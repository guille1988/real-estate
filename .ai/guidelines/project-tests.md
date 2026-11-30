# Project Test Rules

## Pure Pest style

- Every test is declared with `it('verb phrase')`, never `test()`, and its name has no full stop at the end.
- A test never uses `$this`: the helpers come from `Pest\Laravel` (`get`, `post`, `actingAs`, `from`, `artisan`, `travel`, `freezeTime`, `seed`, `assertModelMissing`, `assertDatabaseHas`, ...), imported with `use function Pest\Laravel\...;`. The class under test comes from the container with `app(Foo::class)`.
- Plain values are asserted with `expect()`; Laravel's response and fake assertions (`assertOk()`, `Storage::disk(...)->assertExists()`) stay as they are. A list compared with `toBeEmpty()` passes what it holds as the message (`toBeEmpty($violations->toJson())`), so a failure says what broke.
- A facade a test uses is imported with `use`, never reached through its global alias.

## Where a test lives

- A test sits at the same relative path as the class it covers, named `<Class>Test.php`: `tests/Feature/Http/Controllers/...` for controllers, `tests/Feature/Console/Commands/` for commands, `tests/Feature/Routes/ConsoleTest.php` for what `routes/console.php` schedules, `tests/Unit/...` for actions, enums, extensions and providers.
- A test of a behaviour that crosses several classes is named after the behaviour (`PropertiesCacheTest`, `HeadTest`, `AuthorizationTest`).
- Architecture tests live in their own suite, `tests/Architecture`.

## Each test builds its own world

- A test never depends on a function shared with other tests: it builds its own data, query and `Finder`, even when the next test writes the same lines. The only shared helper is `propertiesCache()` in `tests/Pest.php`, which every test that reads the part of the cache the panel empties uses in the same way.
- A dataset carries what the test needs as it is (the fields a form sends), never a value a helper turns into it.
- `beforeEach` and `afterEach` are not used outside `tests/Pest.php`, which keeps every test off the outside world (`Http::preventStrayRequests()`) and on the build (`Vite::useHotFile()`). A cleanup a test needs goes at its own start.
- A Data object is built with `from()`, never with `new`.
- `tests/Architecture/TestsTest.php` fails when one of these breaks.

## Running them

- Tests run against the build, as CI does: `npm run build` comes first on a fresh clone.
- `pest --tia` runs only the tests a change affects; its state lives in `.pest/tia`, outside git.

## Browser tests

- Tests that drive a real Chromium (`pestphp/pest-plugin-browser`, Playwright) live in `tests/Browser`, outside the suites of `phpunit.xml`, so `composer test` never runs them. They run with `composer test:browser`, against the build (`npm run build` first).
- A browser test is written only for what no other test can check: a whole flow through the screen, what the page shows after a request, the back button. Rules, permissions and validation stay in Feature tests.
- `SmokeTest` opens every page without JavaScript errors or console messages, `AccessibilityTest` checks every page with axe (critical and serious issues), and `ResponsiveTest` checks that no page is wider than the screen of a phone. A new page is added to the three.
- Before reading the database, the test asserts something on the page that only the server's answer puts there (its toast, the page it moves to); the assertions wait on their own. Never `wait()` for the database.
- Elements are found by their `id`, their label text or an attribute (`button[aria-label="Next image"]`). A control without visible text has an `aria-label` or an `sr-only` text, which is what the accessibility check asks for anyway.
- The browser of the tests dismisses every native `confirm()`: a test that confirms answers it first with `$page->script('window.confirm = () => true')`. A test never presses a button that opens the file picker; it attaches the file to the input instead.
- The plugin's server keeps a nested file name such as `images[0][file]` flat, so an upload of a form with several files is tested in a Feature test, not in the browser.
- Run the browser suite several times in a row before leaving a new test: one that passes once by timing fails later. `tests/Browser/Screenshots` holds the picture of a failure and stays out of git.

## Stress tests

- `tests/Stress` (`pestphp/pest-plugin-stressless`) sends real requests to the application that is running, outside the suites of `phpunit.xml`; they run with `composer test:stress`.
- The health check answers five visitors at once for five seconds without a failure and with a median under a quarter of a second.
- A public page is limited to twenty requests a second per address (`ThrottleRequests::using('app')`), so under load a part of the requests is refused on purpose: the test of a public page does not count failures, it asserts that 95% of the answers, pages and refusals alike, arrive in under half a second.
