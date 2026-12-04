<?php

declare(strict_types=1);

$name = 'Ada';

$greeting = 'Hello '.str($name)->upper();
$email = str('a')->repeat(3)->toString().'@example.com';
$title = str($name)->upper().'!';
$built = str($name)
    ->prepend('Hello ')
    ->append('!')
    ->toString();
$plain = 'Hello '.$name;
$interpolated = "Hello $name";
