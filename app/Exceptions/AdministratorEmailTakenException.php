<?php

declare(strict_types=1);

namespace App\Exceptions;

use Exception;
use Symfony\Component\HttpFoundation\Response;

final class AdministratorEmailTakenException extends Exception
{
    public function __construct()
    {
        parent::__construct(
            'There is no administrator, and ADMIN_EMAIL belongs to a user who is not one: give the administrator another email.',
            Response::HTTP_CONFLICT,
        );
    }
}
