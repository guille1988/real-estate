<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Actions\StoreAmenities;
use App\Actions\UpdateAmenity;
use App\Enums\CacheTagEnum;
use App\Enums\PageEnum;
use App\Http\Requests\Admin\AmenityBulkDestroyRequest;
use App\Http\Requests\Admin\AmenityIndexRequest;
use App\Http\Requests\Admin\AmenityStoreRequest;
use App\Http\Requests\Admin\AmenityUpdateRequest;
use App\Http\Resources\Admin\EditAmenityResource;
use App\Http\Resources\Admin\IndexAmenityResource;
use App\Http\Resources\Admin\SelectPropertyResource;
use App\Http\Resources\Admin\ShowAmenityResource;
use App\Models\Amenity;
use App\Models\Property;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Routing\Attributes\Controllers\Authorize;
use Inertia\Response;
use Throwable;

final class AmenityController
{
    #[Authorize('index', Amenity::class)]
    public function index(AmenityIndexRequest $request): Response
    {
        $data = $request->toData();

        $amenities = Amenity::query()
            ->forIndexing($data)
            ->paginate(7, page: $data->page)
            ->appends($data->toQueryString())
            ->through(function (Amenity $amenity): JsonResource {
                return $amenity->toResource(IndexAmenityResource::class);
            })->toArray();

        return inertia()->render(PageEnum::AdminAmenitiesIndex->value, [
            'amenities' => fn (): array => $amenities,
        ]);
    }

    /**
     * @throws Throwable
     */
    #[Authorize('create', Amenity::class)]
    public function create(): Response
    {
        $properties = cache()->rememberWithTtl('admin_property_select', function (): ResourceCollection {
            return Property::query()
                ->get(['uuid', 'title'])
                ->toResourceCollection(SelectPropertyResource::class);
        }, CacheTagEnum::Properties);

        return inertia()->render(PageEnum::AdminAmenitiesCreate->value, [
            'properties' => fn (): ResourceCollection => $properties,
        ]);
    }

    #[Authorize('show', 'amenity')]
    public function show(Amenity $amenity): Response
    {
        return inertia()->render(PageEnum::AdminAmenitiesShow->value, [
            'amenity' => fn (): JsonResource => $amenity->toResource(ShowAmenityResource::class),
        ]);
    }

    /**
     * @throws Throwable
     */
    #[Authorize('edit', 'amenity')]
    public function edit(Amenity $amenity): Response
    {
        $properties = cache()->rememberWithTtl('admin_property_select', function (): ResourceCollection {
            return Property::query()
                ->get(['uuid', 'title'])
                ->toResourceCollection(SelectPropertyResource::class);
        }, CacheTagEnum::Properties);

        return inertia()->render(PageEnum::AdminAmenitiesEdit->value, [
            'amenity' => fn (): JsonResource => $amenity->toResource(EditAmenityResource::class),
            'properties' => fn (): ResourceCollection => $properties,
        ]);
    }

    #[Authorize('store', Amenity::class)]
    public function store(AmenityStoreRequest $request, StoreAmenities $action): RedirectResponse
    {
        $action->execute($request->toData());
        cache()->flushTag(CacheTagEnum::Properties);

        return back();
    }

    #[Authorize('bulkDestroy', Amenity::class)]
    public function bulkDestroy(AmenityBulkDestroyRequest $request): RedirectResponse
    {
        Amenity::query()
            ->whereIn('uuid', $request->safe()->array('uuids'))
            ->delete();

        cache()->flushTag(CacheTagEnum::Properties);

        return back();
    }

    #[Authorize('update', 'amenity')]
    public function update(
        AmenityUpdateRequest $request,
        Amenity $amenity,
        UpdateAmenity $action,
    ): RedirectResponse {
        $action->execute($request->toData(), $amenity);
        cache()->flushTag(CacheTagEnum::Properties);

        return back();
    }

    #[Authorize('destroy', 'amenity')]
    public function destroy(Amenity $amenity): RedirectResponse
    {
        $amenity->delete();
        cache()->flushTag(CacheTagEnum::Properties);

        return back();
    }
}
