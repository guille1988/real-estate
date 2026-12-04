<?php

declare(strict_types=1);

namespace App\Extensions\Head;

use App\Enums\PageEnum;
use App\Extensions\Head\Contracts\PageHeadContract;
use Illuminate\Routing\Router;
use Laravel\Head\HeadManager;

final readonly class ConfigurePageHead
{
    public function __construct(
        private HeadManager $head,
        private PageHeads $pageHeads,
        private Router $router,
    ) {}

    public function __invoke(PageEnum $page): void
    {
        $head = $this->pageHeads->getHead($page);

        // The default description is written here, where the language of the visitor is already known.
        $this->head->description(__('layout.description'));

        match (true) {
            is_null($head) => null,
            is_a($head, PageHeadContract::class, true) => app()->call($head, $this->getRouteModels()),
            default => $this->head->title($head),
        };

        if (str($page->value)->startsWith('admin/')) {
            $this->head->hiddenFromRobots();
        }
    }

    /**
     * The models of the route being rendered, keyed by class so each head receives the one it asks for.
     *
     * @return array<string, mixed>
     */
    private function getRouteModels(): array
    {
        return collect($this->router->current()?->parameters())
            ->mapWithKeys(function (mixed $value, string $name): array {
                $key = is_object($value) ? $value::class : $name;

                return [$key => $value];
            })
            ->all();
    }
}
