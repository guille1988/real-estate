<?php

declare(strict_types=1);

namespace App\Exceptions;

use App\Actions\GetMonthlyStats;
use Exception;
use Symfony\Component\HttpFoundation\Response;

final class ModelWithoutMonthlyStatsException extends Exception
{
    public function __construct()
    {
        parent::__construct(
            'The dashboard has no card of monthly stats for this model: give it its name in '.GetMonthlyStats::class.'.',
            Response::HTTP_INTERNAL_SERVER_ERROR,
        );
    }
}
