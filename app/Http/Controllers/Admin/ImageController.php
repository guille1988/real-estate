<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Actions\BulkDestroyImages;
use App\Actions\StoreImages;
use App\Actions\UpdateImage;
use App\Enums\CacheTagEnum;
use App\Enums\PageEnum;
use App\Http\Requests\Admin\ImageBulkDestroyRequest;
use App\Http\Requests\Admin\ImageRequest;
use App\Http\Requests\Admin\ImageStoreRequest;
use App\Http\Requests\Admin\ImageUpdateRequest;
use App\Http\Resources\Admin\EditImageResource;
use App\Http\Resources\Admin\IndexImageResource;
use App\Http\Resources\Admin\SelectPropertyResource;
use App\Models\Image;
use App\Models\Property;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Inertia\Response;
use Throwable;

final class ImageController
{
    public function index(ImageRequest $request): Response
    {
        $data = $request->toData();

        $images = Image::query()
            ->forIndexing($data)
            ->paginate(7, page: $data->page)
            ->appends($data->toQueryString())
            ->through(function (Image $image): JsonResource {
                return $image->toResource(IndexImageResource::class);
            })->toArray();

        return inertia()->render(PageEnum::AdminImagesIndex->value, [
            'images' => fn (): array => $images,
        ]);
    }

    /**
     * @throws Throwable
     */
    public function create(): Response
    {
        $properties = cache()->rememberWithTtl('admin_property_select', function (): ResourceCollection {
            return Property::query()
                ->get(['uuid', 'title'])
                ->toResourceCollection(SelectPropertyResource::class);
        }, CacheTagEnum::Properties);

        return inertia()->render(PageEnum::AdminImagesCreate->value, [
            'properties' => fn (): ResourceCollection => $properties,
        ]);
    }

    /**
     * @throws Throwable
     */
    public function edit(Image $image): Response
    {
        $properties = cache()->rememberWithTtl('admin_property_select', function (): ResourceCollection {
            return Property::query()
                ->get(['uuid', 'title'])
                ->toResourceCollection(SelectPropertyResource::class);
        }, CacheTagEnum::Properties);

        return inertia()->render(PageEnum::AdminImagesEdit->value, [
            'image' => fn (): JsonResource => $image->toResource(EditImageResource::class),
            'properties' => fn (): ResourceCollection => $properties,
        ]);
    }

    /**
     * @throws Throwable
     */
    public function store(ImageStoreRequest $request, StoreImages $action): RedirectResponse
    {
        $action->execute($request->toData());
        cache()->flushTag(CacheTagEnum::Properties);

        return back();
    }

    public function bulkDestroy(ImageBulkDestroyRequest $request, BulkDestroyImages $action): RedirectResponse
    {
        $action->execute($request->toData());
        cache()->flushTag(CacheTagEnum::Properties);

        return back();
    }

    /**
     * @throws Throwable
     */
    public function update(ImageUpdateRequest $request, Image $image, UpdateImage $action): RedirectResponse
    {
        $action->execute($request->toData(), $image);
        cache()->flushTag(CacheTagEnum::Properties);

        return back();
    }

    public function destroy(Image $image): RedirectResponse
    {
        $image->deleteCompletely();
        cache()->flushTag(CacheTagEnum::Properties);

        return back();
    }
}
