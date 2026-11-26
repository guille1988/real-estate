<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\PropertyMessageRequest;
use App\Models\PropertyMessage;
use Illuminate\Http\RedirectResponse;

final class PropertyMessageController
{
    public function __invoke(PropertyMessageRequest $request): RedirectResponse
    {
        PropertyMessage::query()
            ->create($request->toData()->toArray());

        return back();
    }
}
