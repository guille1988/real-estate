<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Actions\BulkDestroyProperties;
use App\Actions\DestroyProperty;
use App\Actions\GetRangeOfMax;
use App\Enums\CacheTagEnum;
use App\Enums\PageEnum;
use App\Enums\PropertyLocationEnum;
use App\Enums\PropertyTypeEnum;
use App\Http\Requests\Admin\PropertyBulkDestroyRequest;
use App\Http\Requests\Admin\PropertyIndexRequest;
use App\Http\Requests\Admin\PropertyStoreRequest;
use App\Http\Requests\Admin\PropertyUpdateRequest;
use App\Http\Resources\Admin\IndexPropertyResource;
use App\Http\Resources\Admin\ShowPropertyResource;
use App\Models\Property;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Routing\Attributes\Controllers\Authorize;
use Illuminate\Support\Collection;
use Inertia\Response;
use Throwable;

final class PropertyController
{
    /**
     * @throws Throwable
     */
    #[Authorize('index', Property::class)]
    public function index(PropertyIndexRequest $request, GetRangeOfMax $action): Response
    {
        $data = $request->toData();

        $properties = Property::query()
            ->forIndexing($data)
            ->paginate(7, page: $data->page)
            ->appends($data->toQueryString())
            ->through(function (Property $property): JsonResource {
                return $property->toResource(IndexPropertyResource::class);
            })->toArray();

        return inertia()->render(PageEnum::AdminPropertiesIndex->value, [
            'properties' => fn (): array => $properties,
            'locations' => fn (): Collection => PropertyLocationEnum::toResponse(),
            'types' => fn (): Collection => PropertyTypeEnum::toResponse(),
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

    #[Authorize('create', Property::class)]
    public function create(): Response
    {
        return inertia()->render(PageEnum::AdminPropertiesCreate->value, [
            'locations' => fn (): Collection => PropertyLocationEnum::toResponse(),
            'types' => fn (): Collection => PropertyTypeEnum::toResponse(),
        ]);
    }

    #[Authorize('edit', 'property')]
    public function edit(Property $property): Response
    {
        return inertia()->render(PageEnum::AdminPropertiesEdit->value, [
            'locations' => fn (): Collection => PropertyLocationEnum::toResponse(),
            'types' => fn (): Collection => PropertyTypeEnum::toResponse(),
            'property' => fn (): array => [
                ...$property->except(['id', 'created_at', 'updated_at']),
                'type' => $property->type->toFrontend(),
                'location' => $property->location->toFrontend(),
            ],
        ]);
    }

    #[Authorize('show', 'property')]
    public function show(Property $property): Response
    {
        return inertia()->render(PageEnum::AdminPropertiesShow->value, [
            'property' => fn (): JsonResource => $property->toResource(ShowPropertyResource::class),
        ]);
    }

    /**
     * @throws Throwable
     */
    #[Authorize('store', Property::class)]
    public function store(PropertyStoreRequest $request): RedirectResponse
    {
        Property::query()
            ->create($request->toData()->toArray());

        cache()->flushTag(CacheTagEnum::Properties);

        return back();
    }

    /**
     * @throws Throwable
     */
    #[Authorize('bulkDestroy', Property::class)]
    public function bulkDestroy(PropertyBulkDestroyRequest $request, BulkDestroyProperties $action): RedirectResponse
    {
        $action->execute($request->toData());

        cache()->flushTag(CacheTagEnum::Properties);

        return back();
    }

    #[Authorize('update', 'property')]
    public function update(Property $property, PropertyUpdateRequest $request): RedirectResponse
    {
        $property->update($request->toData()->toArray());

        cache()->flushTag(CacheTagEnum::Properties);

        return back();
    }

    /**
     * @throws Throwable
     */
    #[Authorize('destroy', 'property')]
    public function destroy(Property $property, DestroyProperty $action): RedirectResponse
    {
        $action->execute($property);

        cache()->flushTag(CacheTagEnum::Properties);

        return back();
    }
}
