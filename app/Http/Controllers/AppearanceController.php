<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\CookieEnum;
use App\Http\Requests\AppearanceRequest;
use Illuminate\Http\RedirectResponse;

final class AppearanceController
{
    public function update(AppearanceRequest $request): RedirectResponse
    {
        // The cookie keeps the value as the browser sent it, which the request checked is one it knows.
        $appearance = $request->safe()
            ->string('appearance')
            ->toString();

        cookie()->queue(
            CookieEnum::Appearance->toFrontend(),
            $appearance,
            config()->integer('session.preference_lifetime'),
        );

        return back();
    }
}
