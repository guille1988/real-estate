<?php

declare(strict_types=1);

namespace App\Data;

use Illuminate\Http\UploadedFile;
use SensitiveParameter;

final readonly class ProfileData extends AbstractData
{
    public function __construct(
        public string $name,
        #[SensitiveParameter] public ?string $password = null,
        public ?UploadedFile $thumbnail = null,
    ) {}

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
            ->all();
    }

    private function doesntHavePassword(): bool
    {
        return is_null($this->password);
    }
}
