<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Actions\UpdateProfile;
use App\Enums\PageEnum;
use App\Http\Requests\ProfileRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Inertia\Response;

final class ProfileController
{
    public function edit(): Response
    {
        return inertia()->render(PageEnum::AdminProfile->value);
    }

    public function update(ProfileRequest $request, UpdateProfile $action): RedirectResponse
    {
        /**
         * @var User $user
         */
        $user = auth()->user();

        $action->execute($user, $request->toData());

        return back();
    }
}
