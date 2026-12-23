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
        /*
         * The files stay out of the input: Laravel refuses as not uploaded any file whose
         * key is also in the input, because a text sent there could pass for the file.
         */
        $request->replace($this->keyCaseSupport->toSnakeKeys($request->array()));
        $request->files->replace($this->keyCaseSupport->toSnakeKeys($request->files->all()));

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
