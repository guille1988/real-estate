<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\AppearanceEnum;
use App\Http\Requests\Admin\AppearanceRequest;
use App\Models\User;
use Illuminate\Container\Attributes\CurrentUser;
use Illuminate\Http\RedirectResponse;

final class AppearanceController
{
    public function update(AppearanceRequest $request, #[CurrentUser] User $user): RedirectResponse
    {
        $appearance = $request->safe()
            ->string('appearance')
            ->toString();

        $user->update(['appearance' => AppearanceEnum::fromFrontend($appearance)]);

        return back();
    }
}
