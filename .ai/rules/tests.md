---
paths:
    - 'tests/**'
---

# Tests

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

- A test never depends on a function shared with other tests: it builds its own data, query and `Finder`, even when the next test writes the same lines. What is shared is only what a whole family of tests uses in the same way: `propertiesCache()` and the datasets `likeWildcards`, `systemAppearances` and `languages` in `tests/Pest.php`, and the classes of `tests/Support` (the bases of the tests of the PHPStan extensions and `Translations::of()`).
- A dataset carries what the test needs as it is (the fields a form sends), never a value a helper turns into it.
- `beforeEach` and `afterEach` are not used outside `tests/Pest.php`, which keeps every test off the outside world (`Http::preventStrayRequests()`) and on the build (`Vite::useHotFile()`). A cleanup a test needs goes at its own start.
- A Data object is built with `from()`, never with `new`.
- `tests/Architecture/TestsTest.php` fails when one of these breaks.

## Running them

- Tests run against the build, as CI does: `npm run build` comes first, and `make test` runs it on its own.
- `pest --tia` runs only the tests a change affects; its state lives in `.pest/tia`, outside git.
