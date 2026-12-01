<?php

declare(strict_types=1);

namespace App\Actions;

use App\Enums\AppearanceEnum;
use App\Enums\CookieEnum;
use App\Models\User;
use Illuminate\Http\Request;

final readonly class GetAppearance
{
    /*
     * Like the language, the panel and the public site keep an appearance each: the panel the one its
     * administrator saved, the site the one of the visitor's cookie. Until one is picked, the system's.
     */
    public function execute(Request $request): AppearanceEnum
    {
        $user = $request->routeIs('admin.*')
            ? $request->user()
            : null;

        $panelAppearance = $user instanceof User
            ? $user->appearance
            : null;

        $cookieAppearance = AppearanceEnum::tryFromFrontend($request->cookies->getString(CookieEnum::Appearance->toFrontend()));

        return $panelAppearance ?? $cookieAppearance ?? AppearanceEnum::System;
    }
}
