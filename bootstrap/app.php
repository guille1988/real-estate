<?php

declare(strict_types=1);

use App\Actions\GetAppearance;
use App\Actions\GetLocale;
use App\Enums\CookieEnum;
use App\Enums\PageEnum;
use App\Http\Middleware\HandleInertiaRequestMiddleware;
use App\Http\Middleware\HandlePreferencesMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Session\TokenMismatchException;
use Laravel\Head\Facades\Head;
use Symfony\Component\HttpFoundation\Response;

$basePath = str(__DIR__)
    ->dirname()
    ->toString();

return Application::configure(basePath: $basePath)
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->redirectGuestsTo(fn (): string => route('admin.login.create'));
        $middleware->authenticateSessions();

        // The 404 of an address that matches no route runs no middleware, and still reads the language of the visitor.
        $middleware->encryptCookies(except: CookieEnum::frontendValues());

        $middleware->web(append: [
            ThrottleRequests::using('app'),
            HandlePreferencesMiddleware::class,
            HandleInertiaRequestMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->respond(function (Response $response, Throwable $exception, Request $request): Response {
            /**
             * @var int[] $statusCodes
             */
            $statusCodes = [
                Response::HTTP_FORBIDDEN,
                Response::HTTP_NOT_FOUND,
                Response::HTTP_INTERNAL_SERVER_ERROR,
                Response::HTTP_SERVICE_UNAVAILABLE,
            ];

            $statusCode = $response->getStatusCode();

            if (app()->isProduction() && in_array($statusCode, $statusCodes, true)) {
                $locale = app(GetLocale::class)->execute($request);
                $appearance = app(GetAppearance::class)->execute($request);

                app()->setLocale($locale->value);
                view()->share('appearance', $appearance);
                Head::title(__("errors.$statusCode.title"));

                return inertia()->render(PageEnum::Error, [
                    'status_code' => $statusCode,
                    'locale' => $locale->toFrontend(),
                    'appearance' => $appearance->toFrontend(),
                ])
                    ->toResponse($request)
                    ->setStatusCode($statusCode);
            }

            $isTooManyAttempts = $statusCode === Response::HTTP_TOO_MANY_REQUESTS && ! $request->isMethodSafe();

            /*
             * A form that is sent too often gets its answer where it shows its errors, with the time
             * left to wait. A page that is only read keeps the plain answer of the throttle. A form sent
             * as JSON gets the same error as JSON: a redirect would be followed and read as a success.
             */
            if ($isTooManyAttempts) {
                $seconds = max(1, (int) $response->headers->get('Retry-After'));
                $message = trans_choice('auth.too_many_attempts', $seconds, ['seconds' => $seconds]);

                return $request->expectsJson()
                    ? response()->json(['message' => $message, 'errors' => ['email' => [$message]]], Response::HTTP_UNPROCESSABLE_ENTITY)
                    : back()->withErrors(['email' => $message]);
            }

            if ($exception->getPrevious() instanceof TokenMismatchException) {
                return back()->withErrors([
                    'email' => __('auth.page_expired'),
                ]);
            }

            return $response;
        });
    })->create();
