<?php

declare(strict_types=1);

namespace App\Exceptions;

use Exception;
use Symfony\Component\HttpFoundation\Response;

final class UnexpectedAuthenticatableException extends Exception
{
    public function __construct()
    {
        parent::__construct(
            'The right password belongs to something that is not a user of the panel.',
            Response::HTTP_INTERNAL_SERVER_ERROR,
        );
    }
}
