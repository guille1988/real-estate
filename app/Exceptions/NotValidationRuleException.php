<?php

declare(strict_types=1);

namespace App\Exceptions;

use Exception;
use Symfony\Component\HttpFoundation\Response;

final class NotValidationRuleException extends Exception
{
    public function __construct()
    {
        parent::__construct(
            'The class given to Rule::custom() is not a validation rule.',
            Response::HTTP_INTERNAL_SERVER_ERROR,
        );
    }
}
