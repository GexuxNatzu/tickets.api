<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Defaults
    |--------------------------------------------------------------------------
    */

    'defaults' => [
        'guard' => 'api',           // Tu configuración correcta
        'passwords' => 'clientes',
    ],

    /*
    |--------------------------------------------------------------------------
    | Guards
    |--------------------------------------------------------------------------
    */

    'guards' => [
        'web' => [                  // Recomendado: Déjalo aunque no lo uses por defecto
            'driver' => 'session',
            'provider' => 'users',  // O 'clientes' si quieres que la web también use clientes
        ],

        'api' => [
            'driver' => 'sanctum',
            'provider' => 'clientes',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Providers
    |--------------------------------------------------------------------------
    */

    'providers' => [
        'users' => [ // Provider por defecto de Laravel (puedes dejarlo o quitarlo)
            'driver' => 'eloquent',
            'model' => App\Models\User::class,
        ],

        'clientes' => [ // Tu provider personalizado
            'driver' => 'eloquent',
            'model' => App\Models\Cliente::class,
        ],
    ],

    // ... El resto de tu archivo (passwords, timeout) está perfecto ...
    'passwords' => [
        'clientes' => [
            'provider' => 'clientes',
            'table' => 'password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    'password_timeout' => 10800,
];