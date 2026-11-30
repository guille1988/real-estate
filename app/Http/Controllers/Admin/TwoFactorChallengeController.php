<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\PageEnum;
use Illuminate\Http\RedirectResponse;
use Inertia\Response;

/*
 * Fortify checks the code itself, but its page sends whoever arrives without a right password to a
 * route named "login", which the panel names otherwise; this one sends them to the login of the panel.
 */
final class TwoFactorChallengeController
{
    public function create(): Response|RedirectResponse
    {
        $hasPassedThePassword = session()->has('login.id');

        return $hasPassedThePassword
            ? inertia()->render(PageEnum::AdminTwoFactorChallenge)
            : to_route('admin.login.create');
    }
}
