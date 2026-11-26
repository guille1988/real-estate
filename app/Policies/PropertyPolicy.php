<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Property;
use App\Models\User;

final class PropertyPolicy
{
    public function index(User $user): bool
    {
        return $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function edit(User $user): bool
    {
        return $user->isAdmin();
    }

    public function show(User $user): bool
    {
        return $user->isAdmin();
    }

    public function store(User $user): bool
    {
        return $user->isAdmin();
    }

    public function bulkDestroy(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user): bool
    {
        return $user->isAdmin();
    }

    public function destroy(User $user): bool
    {
        return $user->isAdmin();
    }

    /*
     * The public site shows a property to anyone, signed in or
     * not, as long as it has its image, amenities and prices.
     */
    public function showPublicly(?User $user, Property $property): bool
    {
        return $property->canShowProperty(true);
    }

    /*
     * An inquiry is only taken for a property the public site shows.
     */
    public function inquire(?User $user, Property $property): bool
    {
        return $property->canShowProperty(true);
    }
}
