<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Actions\UpdateProfile;
use App\Enums\PageEnum;
use App\Http\Requests\ProfileRequest;
use App\Models\User;
use Illuminate\Container\Attributes\CurrentUser;
use Illuminate\Http\RedirectResponse;
use Inertia\Response;

final class ProfileController
{
    public function edit(#[CurrentUser] User $user): Response
    {
        return inertia()->render(PageEnum::AdminProfile, [
            'two_factor_enabled' => $user->hasEnabledTwoFactorAuthentication(...),
        ]);
    }

    public function update(ProfileRequest $request, #[CurrentUser] User $user, UpdateProfile $action): RedirectResponse
    {
        $action->execute($user, $request->toData());

        return back();
    }
}
