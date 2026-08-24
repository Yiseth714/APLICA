<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Supabase Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration settings for connecting with Supabase REST API, Auth,
    | Realtime, and Storage services.
    |
    */

    'url' => env('SUPABASE_URL'),

    'key' => env('SUPABASE_KEY', env('SUPABASE_PUBLISHABLE_KEY')),

    'publishable_key' => env('SUPABASE_PUBLISHABLE_KEY'),

    'service_role_key' => env('SUPABASE_SERVICE_ROLE_KEY', null),

    'database' => [
        'host' => env('DB_HOST'),
        'port' => env('DB_PORT', '5432'),
        'database' => env('DB_DATABASE'),
        'username' => env('DB_USERNAME'),
        'sslmode' => env('DB_SSLMODE', 'require'),
    ],

];
