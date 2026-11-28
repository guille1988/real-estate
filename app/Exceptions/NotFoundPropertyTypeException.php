<?php

declare(strict_types=1);

namespace App\Exceptions;

use App\Enums\PropertyTypeEnum;
use Exception;
use Symfony\Component\HttpFoundation\Response;

final class NotFoundPropertyTypeException extends Exception
{
    public function __construct()
    {
        parent::__construct(
            'This property type is missing. Please add it to '.PropertyTypeEnum::class.' enum class.',
            Response::HTTP_NOT_FOUND,
        );
    }
}
