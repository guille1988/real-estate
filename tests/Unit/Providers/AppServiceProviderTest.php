<?php

declare(strict_types=1);

use App\Enums\CacheTagEnum;
use App\Http\Resources\IndexPropertyResource;
use App\Models\Property;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Pagination\LengthAwarePaginator;

use function Pest\Laravel\travel;

it('remembers an item under its tag, apart from the items that have none', function (): void {
    $value = cache()->rememberWithTtl('listing', fn (): string => 'of properties', CacheTagEnum::Properties);

    expect($value)->toBe('of properties')
        ->and(propertiesCache()->get('listing'))->toBe('of properties')
        ->and(cache()->has('listing'))->toBeFalse();
});

it('remembers an item for the time to live of the application, and not after it', function (?CacheTagEnum $tag): void {
    $timesAsked = 0;

    $callback = function () use (&$timesAsked): string {
        $timesAsked++;

        return 'a value';
    };

    cache()->rememberWithTtl('item', $callback, $tag);
    cache()->rememberWithTtl('item', $callback, $tag);

    expect($timesAsked)->toBe(1);

    travel(config()->integer('cache.ttl') + 1)->seconds();

    cache()->rememberWithTtl('item', $callback, $tag);

    expect($timesAsked)->toBe(2);
})->with([
    'without a tag' => [null],
    'with a tag' => [CacheTagEnum::Properties],
]);

it('does not keep an empty result, with a tag or without one', function (?CacheTagEnum $tag): void {
    $value = cache()->rememberUnlessEmpty('options', fn (): array => [], $tag);

    expect($value)->toBe([])
        ->and(cache()->has('options'))->toBeFalse()
        ->and(propertiesCache()->has('options'))->toBeFalse();
})->with([
    'without a tag' => [null],
    'with a tag' => [CacheTagEnum::Properties],
]);

it('keeps a result that is not empty under its tag and answers from it the next time', function (): void {
    $timesAsked = 0;

    $callback = function () use (&$timesAsked): array {
        $timesAsked++;

        return ['an option'];
    };

    cache()->rememberUnlessEmpty('options', $callback, CacheTagEnum::Properties);
    $second = cache()->rememberUnlessEmpty('options', $callback, CacheTagEnum::Properties);

    expect($second)->toBe(['an option'])
        ->and($timesAsked)->toBe(1)
        ->and(propertiesCache()->has('options'))->toBeTrue();
});

it('keeps a resource as itself, with its model inside, the first time and from the cache', function (): void {
    $property = Property::factory()
        ->create();

    $resource = fn (): JsonResource => $property->toResource(IndexPropertyResource::class);

    $first = cache()->rememberWithTtl('property', $resource);
    $cached = cache()->rememberWithTtl('property', $resource);

    $cachedProperty = $cached->resource;

    throw_unless($cachedProperty instanceof Property, 'The cache gave back no property.');

    expect($first)->toBeInstanceOf(IndexPropertyResource::class)
        ->and($cached)->toBeInstanceOf(IndexPropertyResource::class)
        ->and($cachedProperty->uuid)->toBe($property->uuid);
});

it('gives back an empty collection of resources as it is, and keeps nothing', function (): void {
    $value = cache()->rememberUnlessEmpty('faq', fn (): ResourceCollection => JsonResource::collection([]));

    expect($value)->toHaveCount(0)
        ->and(cache()->has('faq'))->toBeFalse();
});

it('keeps a listing as its paginator of resources, which comes back from the cache with its rows', function (): void {
    $property = Property::factory()
        ->create();

    $listing = fn (): LengthAwarePaginator => Property::query()
        ->paginate(20)
        ->through(fn (Property $row): JsonResource => $row->toResource(IndexPropertyResource::class));

    cache()->rememberUnlessEmpty('listing', $listing);

    $cached = cache()->rememberUnlessEmpty('listing', $listing);

    $cachedRow = $cached->first();
    $cachedProperty = $cachedRow?->resource;

    throw_unless($cachedProperty instanceof Property, 'The cache gave back no property.');

    expect($cached->total())->toBe(1)
        ->and($cachedRow)->toBeInstanceOf(IndexPropertyResource::class)
        ->and($cachedProperty->uuid)->toBe($property->uuid);
});

it('empties the items of a tag and leaves the others where they are', function (): void {
    cache()->rememberWithTtl('listing', fn (): string => 'of properties', CacheTagEnum::Properties);
    cache()->rememberWithTtl('faq', fn (): string => 'the questions');

    cache()->flushTag(CacheTagEnum::Properties);

    expect(propertiesCache()->has('listing'))->toBeFalse()
        ->and(cache()->get('faq'))->toBe('the questions');
});

it('prepares a searched text for a LIKE that contains it, escaping its wildcards and its escape character', function (string $searched, string $pattern): void {
    expect(str($searched)->prepareForLikeClause())->toBe($pattern);
})->with([
    'a plain text' => ['sunny house', '%sunny house%'],
    'a percent sign' => ['100%', '%100\\%%'],
    'an underscore' => ['a_b', '%a\\_b%'],
    'a backslash' => ['a\\b', '%a\\\\b%'],
]);
