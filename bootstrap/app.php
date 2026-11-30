<?php

declare(strict_types=1);

use App\Enums\PageEnum;
use App\Http\Middleware\HandleInertiaRequestMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Session\TokenMismatchException;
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

        $middleware->web(append: [
            ThrottleRequests::using('app'),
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
                return inertia()->render(PageEnum::Error, ['status_code' => $statusCode])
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
                $unit = str('second')->plural($seconds);
                $message = "Too many attempts. Please try again in $seconds $unit.";

                return $request->expectsJson()
                    ? response()->json(['message' => $message, 'errors' => ['email' => [$message]]], Response::HTTP_UNPROCESSABLE_ENTITY)
                    : back()->withErrors(['email' => $message]);
            }

            if ($exception->getPrevious() instanceof TokenMismatchException) {
                return back()->withErrors([
                    'email' => 'The page expired, please try again.',
                ]);
            }

            return $response;
        });
    })->create();
