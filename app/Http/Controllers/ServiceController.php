<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\PageEnum;
use Inertia\Response;

final class ServiceController
{
    public function __invoke(): Response
    {
        return inertia()->render(PageEnum::Services->value);
    }
}
