<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\PropertyInquireRequest;
use App\Models\Property;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Attributes\Controllers\Authorize;

final class PropertyInquiryController
{
    #[Authorize('inquire', 'property')]
    public function __invoke(PropertyInquireRequest $request, Property $property): RedirectResponse
    {
        $inquiry = $request->safe(['first_name', 'last_name', 'email', 'phone', 'message']);

        $property->inquiries()->create($inquiry);

        return back();
    }
}
