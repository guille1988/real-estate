<?php

declare(strict_types=1);

namespace App\Exceptions;

use Exception;
use Symfony\Component\HttpFoundation\Response;

final class PropertyImagesNotDeletedException extends Exception
{
    public function __construct()
    {
        parent::__construct(
            'The folder of the photos of the property could not be deleted from the disk, so its records were kept.',
            Response::HTTP_INTERNAL_SERVER_ERROR,
        );
    }
}
