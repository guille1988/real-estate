<?php

declare(strict_types=1);

namespace App\Providers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Laravel\Horizon\Horizon;
use Laravel\Horizon\HorizonApplicationServiceProvider;

final class HorizonServiceProvider extends HorizonApplicationServiceProvider
{
    /*
     * Unlike the Horizon default, the local environment is not exempt: only administrators may
     * view the dashboard in every environment.
     */
    protected function authorization(): void // @pest-arch-ignore-line
    {
        $this->gate();

        Horizon::auth(fn (Request $request): bool => Gate::check('viewHorizon', [$request->user()]));
    }

    protected function gate(): void // @pest-arch-ignore-line
    {
        Gate::define('viewHorizon', fn (User $user): bool => $user->isAdmin());
    }
}
