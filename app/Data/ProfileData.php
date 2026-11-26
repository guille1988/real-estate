<?php

declare(strict_types=1);

namespace App\Data;

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;

final readonly class ProfileData extends AbstractData
{
    public function __construct(
        public string $name,
        public ?string $password = null,
        public ?UploadedFile $thumbnail = null,
    ) {}

    /*
     * Check if the password is null.
     */
    private function doesntHavePassword(): bool
    {
        return is_null($this->password);
    }

    /*
     * Check if the password is not null.
     */
    private function hasPassword(): bool
    {
        return is_string($this->password);
    }

    /*
     * Check if the thumbnail is not null.
     */
    public function hasThumbnail(): bool
    {
        return $this->thumbnail instanceof UploadedFile;
    }

    /*
     * Check if the password is the same
     * as the current password of the user.
     */
    public function hasCurrentPasswordOf(User $user): bool
    {
        /**
         * @var string $password
         */
        $password = $this->password;

        return $this->hasPassword() &&
            Hash::check($password, $user->password);
    }

    /**
     * The user as it is stored: the thumbnail is stored apart, and the password only when a new one came.
     *
     * @return array<string, mixed>
     */
    public function toUser(): array
    {
        $fieldsStoredApart = $this->doesntHavePassword()
            ? ['thumbnail', 'password']
            : ['thumbnail'];

        return collect($this->toArray())
            ->except($fieldsStoredApart)
            ->toArray();
    }
}
