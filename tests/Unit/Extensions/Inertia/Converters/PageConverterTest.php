<?php

declare(strict_types=1);

use App\Enums\PageEnum;
use App\Extensions\Inertia\Converters\PageConverter;

it('turns the props into camelCase and leaves the rest of the page as Inertia built it', function (): void {
    $page = app(PageConverter::class)->toCamelCase([
        'component' => PageEnum::AdminPropertiesIndex->value,
        'props' => ['captcha_site_key' => 'key', 'properties' => ['data' => [['is_featured' => true, 'low_quality_image' => null]]]],
        'url' => '/admin/properties?is_featured=1',
    ]);

    expect($page)->toBe([
        'component' => PageEnum::AdminPropertiesIndex->value,
        'props' => ['captchaSiteKey' => 'key', 'properties' => ['data' => [['isFeatured' => true, 'lowQualityImage' => null]]]],
        'url' => '/admin/properties?is_featured=1',
    ]);
});

it('names the deferred props in camelCase, as the client looks them up among the props', function (): void {
    $page = app(PageConverter::class)->toCamelCase([
        'props' => ['is_featured' => true],
        'deferredProps' => ['default' => ['properties', 'inquiry_types']],
        'mergeProps' => ['property_messages.data'],
        'onceProps' => ['inquiry_types' => ['prop' => 'inquiry_types', 'expiresAt' => null]],
    ]);

    expect(data_get($page, 'deferredProps'))->toBe(['default' => ['properties', 'inquiryTypes']])
        ->and(data_get($page, 'mergeProps'))->toBe(['propertyMessages.data'])
        ->and(data_get($page, 'onceProps'))->toBe(['inquiryTypes' => ['prop' => 'inquiryTypes', 'expiresAt' => null]]);
});

it('leaves the texts of the props alone when their names are only keys', function (): void {
    $page = app(PageConverter::class)->toCamelCase([
        'scrollProps' => ['property_messages' => ['pageName' => 'messages_page']],
    ]);

    expect(data_get($page, 'scrollProps'))->toBe(['propertyMessages' => ['pageName' => 'messages_page']]);
});
