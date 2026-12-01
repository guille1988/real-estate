<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Config;

$name = config('app.name');
$debug = config()->get('app.debug');
$timezone = Config::get('app.timezone');
config(['app.name' => 'Real Estate']);

$typedName = config()->string('app.name');
$typedDebug = config()->boolean('app.debug');
$typedPort = config()->integer('database.connections.mysql.port');
$typedRatio = config()->float('images.ratio');
$typedDisks = config()->array('filesystems.disks');
config()->set('app.name', 'Real Estate');
$repository = config();
