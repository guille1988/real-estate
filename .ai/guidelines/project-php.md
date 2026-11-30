# Project PHP Rules

## HTTP statuses

- An HTTP status is never written as a number. It is a constant of `Symfony\Component\HttpFoundation\Response`: `abort_unless($allowed, Response::HTTP_NOT_FOUND)`, `$statusCode === Response::HTTP_TOO_MANY_REQUESTS`.
- A status Symfony has no constant for is recognized by what caused it: the 419 of an expired page is `$exception->getPrevious() instanceof TokenMismatchException`.
- In tests, Laravel's named assertion is used when it exists (`assertOk()`, `assertNotFound()`, `assertForbidden()`), and `assertStatus(Response::HTTP_...)` or `toBe(Response::HTTP_...)` otherwise.
- `tests/Architecture/HttpStatusTest.php` fails when a file of `app`, `bootstrap`, `config`, `routes` or `tests` gives or compares a status as a number, and names the file.

## Imports

- Every class is imported with `use` and written by its short name, also in the files that have no namespace (`bootstrap/providers.php`, `config/*.php`, `tests/*`), where Pint does not import it: `AppServiceProvider::class`, never `App\Providers\AppServiceProvider::class`.

## Scheduled tasks

- Every scheduled task lives in `routes/console.php` (`Schedule::command('horizon:snapshot')->everyFiveMinutes();`), never in `withSchedule()` of `bootstrap/app.php`. `tests/Feature/Console/ScheduleTest.php` lists each command with how often it runs.
