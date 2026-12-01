<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\CookieEnum;
use App\Http\Requests\LocaleRequest;
use Illuminate\Http\RedirectResponse;

final class LocaleController
{
    public function update(LocaleRequest $request): RedirectResponse
    {
        // The cookie keeps the value as the browser sent it, which the request checked is one it knows.
        $locale = $request->safe()
            ->string('locale')
            ->toString();

        cookie()->queue(
            CookieEnum::Locale->toFrontend(),
            $locale,
            config()->integer('session.preference_lifetime'),
        );

        return back();
    }
}
