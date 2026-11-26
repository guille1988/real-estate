<?php

declare(strict_types=1);

namespace App\Providers;

use Carbon\CarbonImmutable;
use Illuminate\Auth\Middleware\Authenticate;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

final class AppServiceProvider extends ServiceProvider
{
    /*
     * Configure authentication redirect.
     */
    private function configureAuthenticationRedirect(): void
    {
        Authenticate::redirectUsing(fn (): string => route('admin.login.create'));
    }

    /*
     * Configure commands.
     */
    private function configureCommands(): void
    {
        DB::prohibitDestructiveCommands($this->app->isProduction());
    }

    /*
     * Configure dates.
     */
    private function configureDates(): void
    {
        Date::use(CarbonImmutable::class);
    }

    /*
     * Configure models.
     */
    private function configureModels(): void
    {
        Model::shouldBeStrict(! $this->app->isProduction());
        Model::automaticallyEagerLoadRelationships();
        Model::unguard();
    }

    /**
     * Configure application's password validation.
     *
     * @codeCoverageIgnore
     */
    private function configurePasswordValidation(): void
    {
        if (! $this->app->isProduction()) {
            return;
        }

        Password::defaults(function (): Password {
            return Password::min(8)
                ->max(200)
                ->numbers()
                ->mixedCase()
                ->symbols()
                ->uncompromised();
        });
    }

    /*
     * Configure rate limiting.
     */
    private function configureRateLimiting(): void
    {
        RateLimiter::for('app', function (Request $request): Limit {
            return Limit::perSecond(20)
                ->by($request->user()?->id ?: $request->ip());
        });

        RateLimiter::for('form', function (Request $request): Limit {
            return Limit::perSecond(1)
                ->by($request->user()?->id ?: $request->ip());
        });

        // Where the password of the panel is typed: five a minute for each email from each address.
        RateLimiter::for('login', function (Request $request): Limit {
            $throttleKey = $request->string('email')
                ->lower()
                ->append('|', (string) $request->ip())
                ->transliterate()
                ->toString();

            return Limit::perMinute(5)->by($throttleKey);
        });
    }

    /*
     * Configure resources.
     */
    private function configureResources(): void
    {
        JsonResource::withoutWrapping();
    }

    /*
     * Configure URL.
     */
    private function configureUrl(): void
    {
        url()->forceHttps($this->app->isProduction());
    }

    /*
     * Configure Vite loading strategy.
     */
    private function configureVite(): void
    {
        Vite::useAggressivePrefetching();
    }

    /*
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureAuthenticationRedirect();
        $this->configureCommands();
        $this->configureDates();
        $this->configureModels();
        $this->configurePasswordValidation();
        $this->configureRateLimiting();
        $this->configureResources();
        $this->configureUrl();
        $this->configureVite();
    }
}
