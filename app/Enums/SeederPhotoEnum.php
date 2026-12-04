<?php

declare(strict_types=1);

namespace App\Enums;

/*
 * The folders of the photos of the seeders, kept in git already converted: the photos of the real
 * properties, and the one photo every made-up property gets.
 */
enum SeederPhotoEnum: string
{
    case Properties = 'app/private/seeders/images';
    case Filler = 'app/private/seeders/filler/three_pigs_house';

    public function getPath(): string
    {
        return storage_path($this->value);
    }
}
