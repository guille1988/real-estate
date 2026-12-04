<?php

declare(strict_types=1);

namespace App\Enums;

// The logs the application writes, which clear:log and clear:all may empty.
enum LogEnum: string
{
    case Laravel = 'laravel';
    case Browser = 'browser';
}
