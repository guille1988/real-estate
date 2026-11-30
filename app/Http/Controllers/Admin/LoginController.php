<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\PageEnum;
use App\Http\Requests\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Inertia\Response;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;

final class LoginController
{
    public function create(): Response
    {
        return inertia()->render(PageEnum::AdminLogin);
    }

    public function store(LoginRequest $request): SymfonyResponse
    {
        $credentials = $request->toData()->toUser();

        if (! auth()->attempt($credentials)) {
            return back()->withErrors([
                'email' => 'The provided credentials do not match our records.',
            ])->onlyInput('email');
        }

        session()->regenerate();

        $intended = redirect()->intended(route('admin.dashboard'));

        /*
         * Horizon is not an Inertia page: Inertia would show it inside a modal over the login, so
         * the browser is told to visit it as a whole page.
         */
        $wantsHorizon = str($intended->getTargetUrl())->startsWith(route('horizon.index'));

        return $wantsHorizon
            ? inertia()->location($intended)
            : $intended;
    }

    public function destroy(): RedirectResponse
    {
        auth('web')->logout();

        ($request = request())->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route('admin.login.create');
    }
}
