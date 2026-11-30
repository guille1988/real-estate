<?php

declare(strict_types=1);

namespace App\Providers;

use App\Enums\PageEnum;
use Illuminate\Support\ServiceProvider;
use Inertia\Response;
use Laravel\Fortify\Fortify;

final class FortifyServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        /*
         * The panel keeps its own login, so Fortify registers no route of its own, not even a second
         * door to sign in: routes/web.php registers the routes of the second step it uses.
         */
        Fortify::ignoreRoutes();
    }

    public function boot(): void
    {
        Fortify::confirmPasswordView(fn (): Response => inertia()->render(PageEnum::AdminConfirmPassword));
    }
}
