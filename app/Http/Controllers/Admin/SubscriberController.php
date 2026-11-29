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
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Routing\Attributes\Controllers\Authorize;
use Inertia\Response;

final class SubscriberController
{
    #[Authorize('index', Subscriber::class)]
    public function index(SubscriberIndexRequest $request): Response
    {
        $subscribers = fn (): LengthAwarePaginator => Subscriber::query()
            ->forIndexing($data = $request->toData())
            ->paginate(10, page: $data->page)
            ->appends($data->toQueryString())
            ->through(fn (Subscriber $subscriber): JsonResource => $subscriber->toResource(IndexSubscriberResource::class));

        return inertia()->render(PageEnum::AdminSubscribersIndex, [
            'subscribers' => $subscribers,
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
