<?php

declare(strict_types=1);

use Database\Seeders\AdminSeeder;

$greeting = new class
{
    public function __invoke(): string
    {
        return 'hello';
    }
};

$greeting->__invoke();
$greeting?->__invoke();
$greeting();
app(AdminSeeder::class)();
$greeting->__INVOKE();

app()->call(AdminSeeder::class);

$shout = fn (string $text): string => str($text)->upper()->toString();
$shout('hello');

$length = mb_strlen(...);
$length('hello');
