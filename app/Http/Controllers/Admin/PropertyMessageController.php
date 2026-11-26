<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\PageEnum;
use App\Enums\PropertyMessageBudgetEnum;
use App\Enums\PropertyTypeEnum;
use App\Http\Requests\Admin\PropertyMessageBulkDestroyRequest;
use App\Http\Requests\Admin\PropertyMessageIndexRequest;
use App\Http\Resources\Admin\IndexPropertyMessageResource;
use App\Http\Resources\Admin\ShowPropertyMessageResource;
use App\Models\PropertyMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Routing\Attributes\Controllers\Authorize;
use Illuminate\Support\Collection;
use Inertia\Response;

final class PropertyMessageController
{
    #[Authorize('index', PropertyMessage::class)]
    public function index(PropertyMessageIndexRequest $request): Response
    {
        $data = $request->toData();

        $propertyMessages = PropertyMessage::query()
            ->forIndexing($data)
            ->paginate(9, page: $data->page)
            ->appends($data->toQueryString())
            ->through(function (PropertyMessage $propertyMessage): JsonResource {
                return $propertyMessage->toResource(IndexPropertyMessageResource::class);
            })->toArray();

        return inertia()->render(PageEnum::AdminPropertyMessagesIndex->value, [
            'property_messages' => fn (): array => $propertyMessages,
            'property_types' => fn (): Collection => PropertyTypeEnum::toResponse(),
            'budget' => fn (): Collection => PropertyMessageBudgetEnum::toResponse(),
        ]);
    }

    #[Authorize('show', 'property_message')]
    public function show(PropertyMessage $propertyMessage): Response
    {
        if ($propertyMessage->unread()) {
            $propertyMessage = $propertyMessage->markAsRead();
        }

        return inertia()->render(PageEnum::AdminPropertyMessagesShow->value, [
            'property_message' => fn (): JsonResource => $propertyMessage->toResource(ShowPropertyMessageResource::class),
        ]);
    }

    #[Authorize('bulkDestroy', PropertyMessage::class)]
    public function bulkDestroy(PropertyMessageBulkDestroyRequest $request): RedirectResponse
    {
        PropertyMessage::query()
            ->whereIn('uuid', $request->safe()->array('uuids'))
            ->delete();

        return back();
    }

    #[Authorize('destroy', 'property_message')]
    public function destroy(PropertyMessage $propertyMessage): RedirectResponse
    {
        $propertyMessage->delete();

        return back();
    }
}
