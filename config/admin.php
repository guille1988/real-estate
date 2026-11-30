<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | Administrator Credentials
    |--------------------------------------------------------------------------
    |
    | The account that owns the application. The administrator state of the
    | user factory and the production path of the database seeder both create
    | it from these values. The email and the password come from the
    | environment (ADMIN_EMAIL, ADMIN_PASSWORD); while either is missing it
    | is an empty text and seeding fails. The user model hashes the password.
    |
    */

    'credentials' => [
        'name' => 'Guillermo Felipetti',
        'email' => env('ADMIN_EMAIL', ''),
        'password' => env('ADMIN_PASSWORD', ''),
    ],

];
