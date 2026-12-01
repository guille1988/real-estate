<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\LocaleEnum;
use App\Http\Requests\Admin\LocaleRequest;
use App\Models\User;
use Illuminate\Container\Attributes\CurrentUser;
use Illuminate\Http\RedirectResponse;

final class LocaleController
{
    public function update(LocaleRequest $request, #[CurrentUser] User $user): RedirectResponse
    {
        $locale = $request->safe()
            ->string('locale')
            ->toString();

        $user->update(['locale' => LocaleEnum::fromFrontend($locale)]);

        return back();
    }
}
