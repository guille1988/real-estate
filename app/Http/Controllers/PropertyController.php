<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Actions\GetRangeOfMax;
use App\Enums\CacheTagEnum;
use App\Enums\PageEnum;
use App\Enums\PropertyAreaRangeEnum;
use App\Enums\PropertyLocationEnum;
use App\Enums\PropertyMessageBudgetEnum;
use App\Enums\PropertyPriceRangeEnum;
use App\Enums\PropertyTypeEnum;
use App\Http\Requests\PropertyInquireRequest;
use App\Http\Requests\PropertyRequest;
use App\Http\Resources\IndexPropertyResource;
use App\Http\Resources\ShowPropertyResource;
use App\Models\Faq;
use App\Models\Property;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Gate;
use Inertia\Response;
use Throwable;

final class PropertyController
{
    /**
     * @throws Throwable
     */
    public function index(PropertyRequest $request, GetRangeOfMax $action): Response
    {
        $data = $request->toData();

        $listing = fn (): LengthAwarePaginator => Property::query()
            ->search($data)
            ->paginate(20, page: $data->page)
            ->through(function (Property $property): array {
                return $property->toResource(IndexPropertyResource::class)->resolve();
            });

        return inertia()->render(PageEnum::Properties->value, [
            'properties' => fn (): LengthAwarePaginator => $data->isCacheable()
                ? cache()->rememberUnlessEmpty($data->getCacheKey(), $listing, CacheTagEnum::Properties)
                : $listing(),
            'filters' => fn (): array => $data->toFilters(),
            'areas' => fn (): Collection => PropertyAreaRangeEnum::toResponse(),
            'locations' => fn (): Collection => PropertyLocationEnum::toResponse(),
            'prices' => fn (): Collection => PropertyPriceRangeEnum::toResponse(),
            'types' => fn (): Collection => PropertyTypeEnum::toResponse(),
            'budgets' => fn (): Collection => PropertyMessageBudgetEnum::toResponse(),
            'bathrooms' => fn (): array => cache()->rememberUnlessEmpty(
                'bathrooms_range',
                fn (): array => $action->execute('bathrooms')->toArray(),
                CacheTagEnum::Properties,
            ),
            'bedrooms' => fn (): array => cache()->rememberUnlessEmpty(
                'bedrooms_range',
                fn (): array => $action->execute('bedrooms')->toArray(),
                CacheTagEnum::Properties,
            ),
        ]);
    }

    /**
     * @throws Throwable
     */
    public function show(Property $property): Response
    {
        /**
         * @var bool $canShowProperty
         */
        $canShowProperty = cache()->rememberWithTtl(
            $property->getCanShowPropertyCacheKey(),
            fn (): bool => $property->canShowProperty(true),
            CacheTagEnum::Properties,
        );

        Gate::allowIf($canShowProperty);

        $cachedProperty = cache()->rememberWithTtl(
            "property_$property->uuid",
            function () use ($property): JsonResource {
                return $property->load([
                    'amenities',
                    'images',
                    'pricingDetails',
                ])->toResource(ShowPropertyResource::class);
            },
            CacheTagEnum::Properties,
        );

        $faq = cache()
            ->rememberWithTtl('faq', function (): ResourceCollection {
                return Faq::query()
                    ->with('faqItems:id,uuid,subtitle,paragraphs,faq_id')
                    ->get([
                        'id',
                        'uuid',
                        'title',
                        'description',
                    ])->toResourceCollection();
            });

        return inertia()->render(PageEnum::PropertyDetails->value, [
            'property' => fn (): JsonResource => $cachedProperty,
            'faq' => fn (): ResourceCollection => $faq,
        ]);
    }

    public function inquire(PropertyInquireRequest $request): RedirectResponse
    {
        /**
         * @var Property $property
         */
        $property = Property::query()
            ->firstWhere('uuid', $request->validated('property_uuid'));
        /**
         * @var array<string, mixed> $inquiry
         */
        $inquiry = $request->safe()->except(['property_uuid', 'terms_agreed']);

        $property->inquiries()->create($inquiry);

        return back();
    }
}
