<?php

declare(strict_types=1);

$path = '/var/www/app/Models/Property.php';

$isModel = str_starts_with($path, '/var/www/app/Models');
$message = sprintf('Found %s', $path);
$exists = file_exists($path);
$timestamp = time();
$image = getimagesize($path);
$encoded = json_encode(['path' => $path]);

$isModelToo = str($path)->startsWith('/var/www/app/Models');
$messageToo = "Found $path";
$hash = md5($path);
$isListed = in_array($path, ['/a', '/b'], true);
$formatter = 'strtoupper';
$upper = $formatter($path);
