<?php

declare(strict_types=1);

namespace App\Data;

use Closure;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Support\Collection;
use Illuminate\Support\Stringable;

/**
 * @implements Arrayable<string, mixed>
 */
abstract readonly class AbstractData implements Arrayable
{
    /**
     * @param  array<string, mixed>  $attributes
     */
    final public static function from(array $attributes): static
    {
        $arguments = self::convertKeys($attributes, self::transformation('camel'));

        return new (static::class)(...$arguments);
    }

    /**
     * @return array<string, mixed>
     */
    final public function toArray(): array
    {
        $properties = array_filter(get_object_vars($this), is_string(...), ARRAY_FILTER_USE_KEY);

        return self::convertKeys($properties, self::transformation('snake'));
    }

    /**
     * @param  array<string, mixed>  $values
     * @param  Closure(Stringable): Stringable  $convertKey
     * @return array<string, mixed>
     */
    private static function convertKeys(array $values, Closure $convertKey): array
    {
        // Only the keys change: a value that is a collection, a model or another Data object stays as it is.
        return collect($values)
            ->mapWithKeys(function (mixed $value, string $key) use ($convertKey): array {
                return [$convertKey(str($key))->toString() => $value];
            })->pipe(fn (Collection $converted): array => iterator_to_array($converted));
    }

    /**
     * @param  'camel'|'snake'  $case
     * @return Closure(Stringable): Stringable
     */
    private static function transformation(string $case): Closure
    {
        return match ($case) {
            'camel' => fn (Stringable $key): Stringable => $key->camel(),
            'snake' => fn (Stringable $key): Stringable => $key->snake(),
        };
    }
}
