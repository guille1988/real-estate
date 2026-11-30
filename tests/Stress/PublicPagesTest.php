<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Http;

use function Pest\Stressless\stress;

/*
 * The rate limiter of the site lets one address ask for twenty pages a second, so under load a part
 * of the requests is turned away on purpose. What must hold is that nobody waits: the pages and the
 * refusals alike keep answering fast.
 */
it('keeps answering a public page fast while many visitors ask for it at once', function (string $path): void {
    $url = url($path);

    /*
     * The first request fills the cache of the page; the load measures the page as visitors get it.
     * Right after the load of the page before, the limiter may still refuse it for a second.
     */
    Http::retry(3, 1000)
        ->get($url)
        ->throw();

    $result = stress($url)
        ->concurrently(5)
        ->for(5)
        ->seconds();

    expect($result->requests()->duration()->p95())->toBeLessThan(500.0);
})->with(['/', '/properties', '/about', '/services', '/contact']);
