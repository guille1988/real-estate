<?php

declare(strict_types=1);

namespace App\Extensions\Head\Contracts;

/*
 * A head built from the records of the page. It declares no method because each head asks for
 * different records in its __invoke(), and the container passes them from the route by class.
 */
interface PageHeadContract {}
