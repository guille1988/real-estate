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

## Constants

- The application declares no constant, neither `const` nor `define()`; only Laravel's own `public/index.php` does. Each value goes where it belongs:
    - A set of values that two places share is an enum of its own, one per thing (`LogEnum` for the logs `clear:log` and `clear:all` empty, `SeederPhotoEnum` for the folders of the photos of the seeders), never one enum that gathers unrelated values.
    - A value only its own class reads is a private property in camelCase (`DatabaseSeeder::$seeders`, `RequestConverter::$partialReloadHeaders`). A class that holds one is not `readonly`, because a readonly property cannot have a default value.
    - What a model knows how to work out is a method of it (`Property::getShortDescription()` cuts the description to the 160 characters search engines show).
    - A value of a test is a variable of that test, even when the next test writes the same lines: a file of Pest has no class to keep a property in.
- A test checks a single fixed value by writing it (`160`), never by reading the one the code uses: a test that reads it would pass with the same mistake. A set of cases is read from its enum (`->with(LogEnum::cases())`), so a new case is tested without touching the test.
- `tests/Architecture/ConstantsTest.php` fails when a file of `app`, `bootstrap`, `config`, `database`, `lang`, `routes` or `tests` declares a constant, the fixtures of PHPStan included.

## Other architecture rules

- An action of `app/Actions` is a `final readonly` class, unless it keeps a fixed value of its own in a property (see Constants), which a readonly class cannot; `tests/Architecture/ActionsTest.php` fails when one is neither.
- A listing of a builder ends its order with the `id`, after the column asked for (`->orderBy($data->getSort(), $data->getDirection())->orderBy('id')`), because MySQL gives the rows that tie in any order and the next page could repeat or skip one of them. `tests/Architecture/BuildersTest.php` fails when one does not.
- A public method of a builder returns the builder, and one of a collection class returns a collection; a closure that only reads a property or calls a method of each item is written with the higher order proxy (`->map->getName()`, `->groupBy->categoryTitle()`).
- A value is compared with null through `isset()` or `is_null()`, never `=== null`.
- A class with `__invoke()` is run through the container, `app()->call(AdminSeeder::class)` or `app()->call(ConfigurePageHead::class, ['page' => $page])`, which builds it and gives its `__invoke()` what it asks for. It is never called by hand: not `->__invoke()`, not `app(AdminSeeder::class)()`, not `$seeder()`. A closure is still called as a function (`$listing()`). `InvokableThroughContainerRule` (PHPStan) reports it.
- A validation rule of `app/Rules` is never built with `new`: the Form Request receives it as a parameter of `rules()`, which Laravel resolves through the container (`public function rules(TurnstileRule $turnstileRule): array`), so a test can swap it. `tests/Architecture/RulesTest.php` fails when a rule is built with `new` or used outside a Form Request.
- The application and the database throw only exceptions of their own, specific to the case: a `final` class of `app/Exceptions` that ends in `Exception`, extends `Exception` and sets its message and its code in a constructor without parameters. It is thrown by its class, `throw_if($condition, PropertyImagesNotDeletedException::class)`, and always through `throw_if` or `throw_unless`, never `throw new`: a `match` whose `default` cannot happen gives `null` there, and the line below throws when it got it (`throw_if(is_null($name), ModelWithoutStatsException::class)`). Never with a message (`throw_if($condition, 'Something failed.')` throws a `RuntimeException` that says nothing of the case) and never as `throw new RuntimeException(...)`. A caught exception may be thrown again as it is. The tests keep `throw_unless($value instanceof Foo, '...')` to tell PHPStan what a value is. `tests/Architecture/ExceptionsTest.php` fails when a file of `app` or `database` throws anything else, naming the file and the line.
- A configuration value is always read with its type: `config()->string('app.name')`, `->integer()`, `->boolean()`, `->float()`, `->array()` or `->collection()`, never `config('app.name')`, `config()->get()` or `Config::get()`; and it is set with `config()->set()`, never `config([...])`. A value the environment may leave out gets a default of its own type in its `config/*.php` (`env('ADMIN_EMAIL', '')`), so reading it typed never fails, and the code checks it is filled (`blank($email)`). `NoUntypedConfigRule` (PHPStan) reports the untyped ones.
- Every middleware ends in `Middleware`, and every class of a folder of `app/Extensions/<Tool>/` ends like its folder (`Heads/PropertyHead`, `Contracts/PageHeadContract`).
- `.env.example` and `.env.testing` list the same keys in the same order.
- The backend never flashes a message for the user; the frontend writes it.
- A union of strings in TypeScript lives in its own file of `resources/js/types/app/types`.
- Pest's `php`, `security`, `laravel` and `strict` presets run over `app`.
