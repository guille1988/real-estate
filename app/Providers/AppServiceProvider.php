<?php

declare(strict_types=1);

namespace App\Providers;

use App\Enums\CacheTagEnum;
use App\Exceptions\NotValidationRuleException;
use App\Models\User;
use Carbon\CarbonImmutable;
use Closure;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Cache\Repository;
use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Stringable;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Throwable;

final class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->configureCache();
        $this->configureCommands();
        $this->configureDates();
        $this->configureGates();
        $this->configureModels();
        $this->configurePasswordValidation();
        $this->configureRateLimiting();
        $this->configureResources();
        $this->configureStringables();
        $this->configureUrl();
        $this->configureValidationRules();
        $this->configureVite();
    }

    private function configureCache(): void
    {
        /*
         * The cache unserializes no class but a paginator (config/cache.php), so a resource is kept
         * as the array Inertia would send, with every nested resource resolved, and never with its
         * models inside.
         */
        $toCacheable = function (mixed $value): mixed {
            if (! $value instanceof JsonResource) {
                return $value;
            }

            return collect()
                ->fromJson($value->toJson())
                ->all();
        };

        /*
         * Nothing is remembered forever: every item expires after the time to live of the
         * application, so what changes outside the panel corrects itself. An item that depends on
         * something the panel changes carries its tag.
         */
        Repository::macro('rememberWithTtl', function (string $key, Closure $callback, ?CacheTagEnum $tag = null) use ($toCacheable): mixed {
            /** @var Repository $this */
            $store = isset($tag)
                ? $this->tags($tag->value)
                : $this;

            return $store->remember($key, config()->integer('cache.ttl'), fn (): mixed => $toCacheable($callback()));
        });

        /*
         * A listing with no records is not kept: the pages nobody has, or the options of an empty
         * table, would stay in the cache as if they were real.
         */
        Repository::macro('rememberUnlessEmpty', function (string $key, Closure $callback, ?CacheTagEnum $tag = null) use ($toCacheable): mixed {
            /** @var Repository $this */
            $store = isset($tag)
                ? $this->tags($tag->value)
                : $this;

            $cached = $store->get($key);

            if (isset($cached)) {
                return $cached;
            }

            $value = $toCacheable($callback());

            return filled($value)
                ? $this->rememberWithTtl($key, fn (): mixed => $value, $tag)
                : $value;
        });

        /*
         * Empties only the items that carry the tag: the rest of the cache and the counters of the
         * rate limiters, which live in the same store, stay.
         */
        Repository::macro('flushTag', function (CacheTagEnum $tag): bool {
            /** @var Repository $this */
            return $this->tags($tag->value)->flush();
        });
    }

    private function configureCommands(): void
    {
        DB::prohibitDestructiveCommands($this->app->isProduction());
    }

    private function configureDates(): void
    {
        Date::use(CarbonImmutable::class);
    }

    // Configure the gates of what has no model behind it.
    private function configureGates(): void
    {
        Gate::define('viewDashboard', fn (User $user): bool => $user->isAdmin());
    }

    private function configureModels(): void
    {
        Model::shouldBeStrict(! $this->app->isProduction());
        Model::automaticallyEagerLoadRelationships();
    }

    /**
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

        RateLimiter::for('login', function (Request $request): Limit {
            $throttleKey = $request->string('email')
                ->lower()
                ->append('|', (string) $request->ip())
                ->transliterate()
                ->toString();

            return Limit::perMinute(5)->by($throttleKey);
        });
    }

    private function configureResources(): void
    {
        JsonResource::withoutWrapping();
    }

    private function configureStringables(): void
    {
        /*
         * A % or _ that the person types means itself, not a wildcard of LIKE; the \ is escaped
         * too, because it is the escape character of LIKE and would undo the others.
         */
        Stringable::macro('prepareForLikeClause', function (): string {
            /** @var Stringable $this */
            return $this->replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'])
                ->wrap('%')
                ->toString();
        });
    }

    private function configureUrl(): void
    {
        url()->forceHttps($this->app->isProduction());
    }

    private function configureValidationRules(): void
    {
        /*
         * A rule of the application is built by the container, so a test can swap it, and written
         * like Laravel's own: Rule::custom(IsValidPath::class) next to Rule::enum(...).
         */
        Rule::macro(
            'custom',
            /**
             * @param  class-string<ValidationRule>  $rule
             * @param  array<string, mixed>  $parameters
             *
             * @throws BindingResolutionException|Throwable
             */
            function (string $rule, array $parameters = []): ValidationRule {
                $validationRule = app()->make($rule, $parameters);

                throw_unless($validationRule instanceof ValidationRule, NotValidationRuleException::class);

                return $validationRule;
            },
        );
    }

    private function configureVite(): void
    {
        Vite::useAggressivePrefetching();
    }
}
