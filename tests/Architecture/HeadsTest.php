<?php

declare(strict_types=1);

use App\Enums\PageEnum;
use App\Extensions\Head\Contracts\PageHeadContract;
use App\Extensions\Head\PageHeads;

it('gives every page a title, a head built from its records, or nothing', function (PageEnum $page): void {
    $head = app(PageHeads::class)->getHead($page);

    expect(is_null($head) || is_a($head, PageHeadContract::class, true) || filled($head))
        ->toBeTrue();
})->with(PageEnum::cases());

arch('every head built from records is invokable and marked with the contract')
    ->expect('App\Extensions\Head\Heads')
    ->classes()
    ->toImplement(PageHeadContract::class)
    ->toHaveMethod('__invoke')
    ->ignoring(PageHeadContract::class);
