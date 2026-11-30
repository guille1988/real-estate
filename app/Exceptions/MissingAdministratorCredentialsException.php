<?php

declare(strict_types=1);

namespace App\Exceptions;

use Exception;
use Symfony\Component\HttpFoundation\Response;

final class MissingAdministratorCredentialsException extends Exception
{
    public function __construct()
    {
        parent::__construct(
            'The administrator has no credentials: set ADMIN_EMAIL and ADMIN_PASSWORD in the .env file.',
            Response::HTTP_INTERNAL_SERVER_ERROR,
        );
    }
}
