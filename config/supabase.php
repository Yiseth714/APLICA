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

    'url' => env('SUPABASE_URL', 'https://ydfrjscwutsbtusedgbt.supabase.co'),

    'key' => env('SUPABASE_KEY', env('SUPABASE_PUBLISHABLE_KEY', 'sb_publishable_2_xA_7nHeo7Ay_axnfWktg_ElmbYDcg')),

    'publishable_key' => env('SUPABASE_PUBLISHABLE_KEY', 'sb_publishable_2_xA_7nHeo7Ay_axnfWktg_ElmbYDcg'),

    'service_role_key' => env('SUPABASE_SERVICE_ROLE_KEY', null),

    'database' => [
        'host' => env('DB_HOST', 'db.ydfrjscwutsbtusedgbt.supabase.co'),
        'port' => env('DB_PORT', '5432'),
        'database' => env('DB_DATABASE', 'postgres'),
        'username' => env('DB_USERNAME', 'postgres'),
        'sslmode' => env('DB_SSLMODE', 'require'),
    ],

];
