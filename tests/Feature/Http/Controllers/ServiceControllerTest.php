<?php

declare(strict_types=1);

use function Pest\Laravel\get;

it('shows the services page', function (): void {
    get(route('services'))
        ->assertOk();
});
