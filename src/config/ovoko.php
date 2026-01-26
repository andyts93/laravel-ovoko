<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Ovoko API Credentials
    |--------------------------------------------------------------------------
    |
    | Access credentials
    |
    */
    'username' => env('OVOKO_USERNAME'),
    'password' => env('OVOKO_PASSWORD'),
    'user_token' => env('OVOKO_USER_TOKEN'),

    /*
    |--------------------------------------------------------------------------
    | Environment Settings
    |--------------------------------------------------------------------------
    */

    'sandbox' => env('OVOKO_SANDBOX', true),
];
