<?php

declare(strict_types=1);

namespace App\Actions;

use App\Enums\CookieEnum;
use App\Enums\LocaleEnum;
use App\Models\User;
use Illuminate\Http\Request;

final readonly class GetLocale
{
    /*
     * The panel and the public site keep a language each: the panel the one its administrator saved,
     * the site the one of the visitor's cookie. Until a language is picked, the browser's is used.
     */
    public function execute(Request $request): LocaleEnum
    {
        $user = $request->routeIs('admin.*')
            ? $request->user()
            : null;

        $panelLocale = $user instanceof User
            ? $user->locale
            : null;

        $cookieLocale = LocaleEnum::tryFromFrontend($request->cookies->getString(CookieEnum::Locale->toFrontend()));

        return $panelLocale ?? $cookieLocale ?? $this->getBrowserLocale($request);
    }

    private function getBrowserLocale(Request $request): LocaleEnum
    {
        $supportedLocales = array_column(LocaleEnum::cases(), 'value');

        return LocaleEnum::from($request->getPreferredLanguage($supportedLocales) ?? config()->string('app.locale'));
    }
}
