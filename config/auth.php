<?php

return [

    'defaults' => [
        'guard' => 'web',
        'passwords' => 'users',
    ],

    'guards' => [

        // Default user / pembeli
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],

        // Admin
        'admin' => [
            'driver' => 'session',
            'provider' => 'admins',
        ],

        // Penjual
        'penjual' => [
            'driver' => 'session',
            'provider' => 'sellers',
        ],
    ],

    'providers' => [

        // Pembeli
        'users' => [
            'driver' => 'eloquent',
            'model' => App\Models\User::class,
        ],

        // Admin
        'admins' => [
            'driver' => 'eloquent',
            'model' => App\Models\Admin::class,
        ],

        // Penjual
        'sellers' => [
            'driver' => 'eloquent',
            'model' => App\Models\Seller::class,
        ],
    ],

    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table' => 'password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    'password_timeout' => 10800,
];
