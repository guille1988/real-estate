<?php

declare(strict_types=1);

namespace App\Extensions\Inertia\Composers;

use App\Extensions\Inertia\Converters\PageConverter;
use Illuminate\View\View;
use Inertia\Ssr\SsrState;

// The first visit paints the page from the HTML, and SSR renders it there too, so both get the converted page.
final readonly class CamelCasePageComposer
{
    public function __construct(
        private PageConverter $pageConverter,
        private SsrState $ssrState,
    ) {}

    public function compose(View $view): void
    {
        $page = $this->pageConverter->toCamelCase(fluent($view->getData())->array('page'));

        $view->with('page', $page);
        $this->ssrState->setPage($page);
    }
}
