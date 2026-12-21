<?php

use App\Models\User;

// Configuración de autenticación.
// Solo dejamos lo que el proyecto usa; el resto lo toma Laravel por defecto.
return [

    // Guard que se usa si no se indica ninguno.
    'defaults' => [
        'guard' => 'web',
        'passwords' => 'users',
    ],

    // Un "guard" define CÓMO se reconoce al usuario en cada petición.
    'guards' => [
        // 'web': usa sesiones (cookies). No lo usamos en la API.
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],

        // 'api': usa tokens JWT. Lo usan las rutas con el middleware 'auth:api'.
        'api' => [
            'driver' => 'jwt',
            'provider' => 'users',
        ],
    ],

    // Un "provider" define DE DÓNDE se obtienen los usuarios: el modelo User (tabla users).
    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => User::class,
        ],
    ],

];
