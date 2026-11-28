<?php

declare(strict_types=1);

$settings = ['appearance' => 'dark'];
$names = ['Ana'];

$appearance = $settings['appearance'];
$settings['locale'] = 'es';
$names[] = 'Luis';
$first = $names[0];

$appearanceWithFallback = data_get($settings, 'appearance', 'light');
data_set($settings, 'locale', 'en');
