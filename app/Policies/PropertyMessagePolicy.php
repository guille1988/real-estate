<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\User;

final class PropertyMessagePolicy
{
    public function index(User $user): bool
    {
        return $user->isAdmin();
    }

    public function show(User $user): bool
    {
        return $user->isAdmin();
    }

    public function bulkDestroy(User $user): bool
    {
        return $user->isAdmin();
    }

    public function destroy(User $user): bool
    {
        return $user->isAdmin();
    }
}
