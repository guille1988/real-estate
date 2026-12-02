<?php

declare(strict_types=1);

namespace App\Exceptions;

use App\Actions\GetLastThirtyDaysStats;
use Exception;
use Symfony\Component\HttpFoundation\Response;

final class ModelWithoutStatsException extends Exception
{
    public function __construct()
    {
        parent::__construct(
            'The dashboard has no card of stats for this model: give it its name in '.GetLastThirtyDaysStats::class.'.',
            Response::HTTP_INTERNAL_SERVER_ERROR,
        );
    }
}
