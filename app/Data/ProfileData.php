<?php

declare(strict_types=1);

namespace App\Data;

use Illuminate\Http\UploadedFile;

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
     * Check if the thumbnail is not null.
     */
    public function hasThumbnail(): bool
    {
        return $this->thumbnail instanceof UploadedFile;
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
