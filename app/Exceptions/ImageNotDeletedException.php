<?php

declare(strict_types=1);

namespace App\Exceptions;

use Exception;
use Symfony\Component\HttpFoundation\Response;

final class ImageNotDeletedException extends Exception
{
    public function __construct()
    {
        parent::__construct(
            'The folder of the photo could not be deleted from the disk, so its record was kept.',
            Response::HTTP_INTERNAL_SERVER_ERROR,
        );
    }
}
