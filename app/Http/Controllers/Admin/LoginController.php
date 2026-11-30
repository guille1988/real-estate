<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\PageEnum;
use App\Exceptions\UnexpectedAuthenticatableException;
use App\Http\Requests\LoginRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Inertia\Response;
use Throwable;

final class LoginController
{
    public function create(): Response
    {
        return inertia()->render(PageEnum::AdminLogin);
    }

    /**
     * @throws Throwable
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $guard = auth()->guard('web');
        $credentials = $request->toData()->toUser();

        if (! $guard->validate($credentials)) {
            return back()->withErrors([
                'email' => 'The provided credentials do not match our records.',
            ])->onlyInput('email');
        }

        $user = $guard->getLastAttempted();

        throw_unless($user instanceof User, UnexpectedAuthenticatableException::class);

        if ($user->hasEnabledTwoFactorAuthentication()) {
            session()->put(['login.id' => $user->getKey(), 'login.remember' => false]);

            return to_route('two-factor.login');
        }

        $guard->login($user);

        session()->regenerate();

        return redirect()->intended(route('admin.dashboard'));
    }

    public function destroy(): RedirectResponse
    {
        auth('web')->logout();

        session()->invalidate();
        session()->regenerateToken();

        return to_route('admin.login.create');
    }
}
