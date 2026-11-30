<?php

declare(strict_types=1);

use App\Enums\CacheTagEnum;
use App\Exceptions\NotValidationRuleException;
use App\Models\Property;
use App\Rules\IsValidPath;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Validation\Rule;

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

it('keeps a resource as the array it sends, with the resources inside it resolved too, the first time and from the cache', function (): void {
    $resource = function (): JsonResource {
        return JsonResource::make(['title' => 'A house', 'image' => JsonResource::make(['path' => 'a.webp'])]);
    };

    $sent = ['title' => 'A house', 'image' => ['path' => 'a.webp']];

    expect(cache()->rememberWithTtl('property', $resource))->toBe($sent)
        ->and(cache()->rememberWithTtl('property', $resource))->toBe($sent)
        ->and(cache()->rememberUnlessEmpty('listing', $resource))->toBe($sent)
        ->and(cache()->rememberUnlessEmpty('listing', $resource))->toBe($sent);
});

it('gives back an empty collection of resources as an empty array, and keeps nothing', function (): void {
    $value = cache()->rememberUnlessEmpty('faq', fn (): ResourceCollection => JsonResource::collection([]));

    expect($value)->toBe([])
        ->and(cache()->has('faq'))->toBeFalse();
});

it('keeps a listing as its paginator, which comes back from the cache with its rows', function (): void {
    $property = Property::factory()
        ->create();

    $listing = fn (): LengthAwarePaginator => Property::query()
        ->paginate(20)
        ->through(fn (Property $row): array => ['uuid' => $row->uuid]);

    cache()->rememberUnlessEmpty('listing', $listing);

    $cached = cache()->rememberUnlessEmpty('listing', $listing);

    expect($cached->items())->toBe([['uuid' => $property->uuid]])
        ->and($cached->total())->toBe(1);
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

it('builds a rule of the application through the container, so a test can swap it', function (): void {
    $swapped = new class implements ValidationRule
    {
        public function validate(string $attribute, mixed $value, Closure $fail): void {}
    };

    app()->instance(IsValidPath::class, $swapped);

    expect(Rule::custom(IsValidPath::class))->toBe($swapped);
});

it('hands a rule of the application the values its constructor asks for', function (): void {
    $rule = new class implements ValidationRule
    {
        public function __construct(public int $limit = 0) {}

        public function validate(string $attribute, mixed $value, Closure $fail): void {}
    };

    $built = Rule::custom($rule::class, ['limit' => 10]);

    expect($built)->toBeInstanceOf($rule::class)
        ->and(data_get($built, 'limit'))->toBe(10);
});

it('refuses a class that is not a validation rule', function (): void {
    Rule::custom(Property::class);
})->throws(NotValidationRuleException::class);
