<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Portfolio Owner
    |--------------------------------------------------------------------------
    |
    | The one account that may manage projects and read the inbox. These values
    | come from the .env file and are used by the DatabaseSeeder.
    |
    */

    'owner' => [
        'name' => env('OWNER_NAME', 'Portfolio Owner'),
        'email' => env('OWNER_EMAIL', 'owner@example.com'),
        'password' => env('OWNER_PASSWORD'),
    ],

];
