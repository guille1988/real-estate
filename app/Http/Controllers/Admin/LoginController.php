<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\PageEnum;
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
        $credentials = $request->toData()->toUser();

        $guard = auth()->guard('web');

        if (! $guard->validate($credentials)) {
            return back()->withErrors([
                'email' => 'The provided credentials do not match our records.',
            ])->onlyInput('email');
        }

        $user = $guard->getLastAttempted();

        throw_unless($user instanceof User, 'A valid password always belongs to a user of the panel.');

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

        ($request = request())->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route('admin.login.create');
    }
}
