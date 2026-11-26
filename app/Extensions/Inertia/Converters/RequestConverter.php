<?php

declare(strict_types=1);

namespace App\Extensions\Inertia\Converters;

use App\Extensions\Inertia\Converters\Support\KeyCaseSupport;
use Illuminate\Http\Request;
use Inertia\Support\Header;

final readonly class RequestConverter
{
    private const array PARTIAL_RELOAD_HEADERS = [
        Header::PARTIAL_ONLY,
        Header::PARTIAL_EXCEPT,
        Header::RESET,
        Header::EXCEPT_ONCE_PROPS,
    ];

    public function __construct(private KeyCaseSupport $keyCaseSupport) {}

    public function toSnakeCase(Request $request): void
    {
        $request->replace($this->keyCaseSupport->toSnakeKeys($request->toArray()));

        collect(self::PARTIAL_RELOAD_HEADERS)
            ->filter(fn (string $header): bool => $request->headers->has($header))
            ->each(function (string $header) use ($request): void {
                $snakeCaseProps = str($request->headers->get($header))
                    ->explode(',')
                    ->map($this->keyCaseSupport->toSnakePath(...))
                    ->implode(',');

                $request->headers->set($header, $snakeCaseProps);
            });
    }
}
