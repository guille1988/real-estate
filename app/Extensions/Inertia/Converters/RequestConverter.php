<?php

declare(strict_types=1);

namespace App\Extensions\Inertia\Converters;

use App\Extensions\Inertia\Converters\Support\KeyCaseSupport;
use Illuminate\Http\Request;
use Inertia\Support\Header;

final class RequestConverter
{
    /** @var list<string> */
    private array $partialReloadHeaders = [
        Header::PARTIAL_ONLY,
        Header::PARTIAL_EXCEPT,
        Header::RESET,
        Header::EXCEPT_ONCE_PROPS,
    ];

    public function __construct(private readonly KeyCaseSupport $keyCaseSupport) {}

    public function toSnakeCase(Request $request): void
    {
        $request->replace($this->keyCaseSupport->toSnakeKeys($request->all()));

        collect($this->partialReloadHeaders)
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
