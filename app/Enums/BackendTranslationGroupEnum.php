<?php

declare(strict_types=1);

namespace App\Enums;

/*
 * The groups of translations only the backend reads: Laravel's own messages and the heads of the
 * pages. Every visitor downloads what lang:export writes, so these stay out of it.
 */
enum BackendTranslationGroupEnum: string
{
    case Auth = 'auth';
    case Heads = 'heads';
    case Pagination = 'pagination';
    case Passwords = 'passwords';
    case Validation = 'validation';
}
