<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\PageEnum;
use App\Http\Requests\Admin\SubscriberBulkDestroyRequest;
use App\Http\Requests\Admin\SubscriberIndexRequest;
use App\Http\Resources\Admin\IndexSubscriberResource;
use App\Models\Subscriber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Routing\Attributes\Controllers\Authorize;
use Inertia\Response;

final class SubscriberController
{
    #[Authorize('index', Subscriber::class)]
    public function index(SubscriberIndexRequest $request): Response
    {
        $data = $request->toData();

        $subscriber = Subscriber::query()
            ->forIndexing($data)
            ->paginate(10, page: $data->page)
            ->appends($data->toQueryString())
            ->through(function (Subscriber $subscriber): JsonResource {
                return $subscriber->toResource(IndexSubscriberResource::class);
            })->toArray();

        return inertia()->render(PageEnum::AdminSubscribersIndex->value, [
            'subscribers' => fn (): array => $subscriber,
        ]);
    }

    #[Authorize('bulkDestroy', Subscriber::class)]
    public function bulkDestroy(SubscriberBulkDestroyRequest $request): RedirectResponse
    {
        Subscriber::query()
            ->whereIn('uuid', $request->safe()->array('uuids'))
            ->delete();

        return back();
    }

    #[Authorize('destroy', 'subscriber')]
    public function destroy(Subscriber $subscriber): RedirectResponse
    {
        $subscriber->delete();

        return back();
    }
}
