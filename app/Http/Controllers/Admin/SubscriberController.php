<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\PageEnum;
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
            ->through(function (Subscriber $subscriber): JsonResource {
                return $subscriber->toResource(IndexSubscriberResource::class);
            });

        return inertia()->render(PageEnum::AdminSubscribersIndex, [
            'subscribers' => $subscribers,
        ]);
    }

    #[Authorize('destroy', 'subscriber')]
    public function destroy(Subscriber $subscriber): RedirectResponse
    {
        $subscriber->delete();

        return back();
    }
}
