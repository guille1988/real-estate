<?php

declare(strict_types=1);

it('shows the services page.', function (): void {
    $this->get(route('services'))
        ->assertOk();
});
