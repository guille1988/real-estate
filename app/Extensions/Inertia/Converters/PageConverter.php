<?php

declare(strict_types=1);

namespace App\Extensions\Inertia\Converters;

use App\Extensions\Inertia\Converters\Support\KeyCaseSupport;

final readonly class PageConverter
{
    // Parts of the page whose keys are prop names; their values are data and keep their text.
    private const array KEYED_BY_PROP = ['props', 'scrollProps', 'liveProps'];

    // Parts of the page that list prop names; the client finds each prop by that name.
    private const array LISTS_PROPS = [
        'sharedProps',
        'mergeProps',
        'prependProps',
        'deepMergeProps',
        'matchPropsOn',
        'deferredProps',
        'rescuedProps',
        'onceProps',
    ];

    public function __construct(private KeyCaseSupport $keyCaseSupport) {}

    /**
     * These parts hold prop names in their values too: `['default' => ['user_rows']]`, `['prop' => 'user_rows']`.
     *
     * @param  array<array-key, mixed>  $names
     * @return array<array-key, mixed>
     */
    private function toCamelNames(array $names): array
    {
        return collect($this->keyCaseSupport->toCamelKeys($names))
            ->map(function (mixed $name): mixed {
                return match (true) {
                    is_array($name) => $this->toCamelNames($name),
                    is_string($name) => $this->keyCaseSupport->toCamelPath($name),
                    default => $name,
                };
            })
            ->toArray();
    }

    /**
     * @param  array<array-key, mixed>  $page
     * @return array<string, mixed>
     */
    public function toCamelCase(array $page): array
    {
        return collect(array_filter($page, is_string(...), ARRAY_FILTER_USE_KEY))
            ->map(function (mixed $content, string $part): mixed {
                if (! is_array($content)) {
                    return $content;
                }

                if (in_array($part, self::KEYED_BY_PROP, true)) {
                    return $this->keyCaseSupport->toCamelKeys($content);
                }

                return in_array($part, self::LISTS_PROPS, true)
                    ? $this->toCamelNames($content)
                    : $content;
            })
            ->toArray();
    }
}
