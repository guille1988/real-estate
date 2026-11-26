<?php

declare(strict_types=1);

namespace App\Extensions\Inertia\Composers;

use App\Extensions\Inertia\Converters\PageConverter;
use Illuminate\View\View;

// The first visit paints the page from the HTML, and SSR renders it from that same page, so both get the converted one.
final readonly class CamelCasePageComposer
{
    public function __construct(private PageConverter $pageConverter) {}

    public function compose(View $view): void
    {
        $page = $this->pageConverter->toCamelCase(fluent($view->getData())->array('page'));

        $view->with('page', $page);
    }
}
