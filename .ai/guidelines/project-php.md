# Project PHP Rules

## HTTP statuses

- An HTTP status is never written as a number. It is a constant of `Symfony\Component\HttpFoundation\Response`: `abort_unless($allowed, Response::HTTP_NOT_FOUND)`, `$statusCode === Response::HTTP_TOO_MANY_REQUESTS`.
- A status Symfony has no constant for is recognized by what caused it: the 419 of an expired page is `$exception->getPrevious() instanceof TokenMismatchException`.
- In tests, Laravel's named assertion is used when it exists (`assertOk()`, `assertNotFound()`, `assertForbidden()`), and `assertStatus(Response::HTTP_...)` or `toBe(Response::HTTP_...)` otherwise.
- `tests/Architecture/HttpStatusTest.php` fails when a file of `app`, `bootstrap`, `config`, `routes` or `tests` gives or compares a status as a number, and names the file.

## Imports

- Every class is imported with `use` and written by its short name, also in the files that have no namespace (`bootstrap/providers.php`, `config/*.php`, `tests/*`), where Pint does not import it: `AppServiceProvider::class`, never `App\Providers\AppServiceProvider::class`.

## Scheduled tasks

- Every scheduled task lives in `routes/console.php` (`Schedule::command('horizon:snapshot')->everyFiveMinutes();`), never in `withSchedule()` of `bootstrap/app.php`. `tests/Feature/Routes/ConsoleTest.php` lists each command with how often it runs.

## Chained calls

- A chain of three or more calls is written with one call per line: the first one on the line of the variable, the class or the function, and each of the others on its own line below, indented one level. It applies to every fluent API: Eloquent, factories, collections, `str()`, `Finder`, test requests.
- A chain is never built inside the header of an `if`, `foreach`, `while` or `for`, nor as the argument of another call: it goes into a variable with a descriptive name first (`$hasImages = $property->images()->exists();`).
- An arrow function that would push its line past 120 characters becomes a regular closure with a body, and a signature longer than 120 characters puts each parameter on its own line.
- `tests/Architecture/ReadabilityTest.php` fails when one of these breaks, naming the file and the line.

## Other architecture rules

- A public method of a builder returns the builder, and one of a collection class returns a collection; a closure that only reads a property or calls a method of each item is written with the higher order proxy (`->map->getName()`, `->groupBy->categoryTitle()`).
- A value is compared with null through `isset()` or `is_null()`, never `=== null`.
- A class with `__invoke()` is run through the container, `app()->call(AdminSeeder::class)` or `app()->call(ConfigurePageHead::class, ['page' => $page])`, which builds it and gives its `__invoke()` what it asks for. It is never called by hand: not `->__invoke()`, not `app(AdminSeeder::class)()`, not `$seeder()`. A closure is still called as a function (`$listing()`). `InvokableThroughContainerRule` (PHPStan) reports it.
- A validation rule of `app/Rules` is never built with `new`: the Form Request receives it as a parameter of `rules()`, which Laravel resolves through the container (`public function rules(TurnstileRule $turnstileRule): array`), so a test can swap it. `tests/Architecture/RulesTest.php` fails when a rule is built with `new` or used outside a Form Request.
- Every middleware ends in `Middleware`, and every class of a folder of `app/Extensions/<Tool>/` ends like its folder (`Heads/PropertyHead`, `Contracts/PageHeadContract`).
- `.env.example` and `.env.testing` list the same keys in the same order.
- The backend never flashes a message for the user; the frontend writes it.
- A union of strings in TypeScript lives in its own file of `resources/js/types/app/types`.
- Pest's `php`, `security`, `laravel` and `strict` presets run over `app`.
