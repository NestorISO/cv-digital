<?php

// Configuración de JWT (librería php-open-source-saver/jwt-auth).
// Aquí están las opciones principales; las demás usan el valor por defecto de la librería.
return [

    // Clave secreta con la que se FIRMAN los tokens. Se genera con: php artisan jwt:secret
    'secret' => env('JWT_SECRET'),

    // Tiempo de vida del token en minutos (60 = 1 hora). Después expira.
    'ttl' => (int) env('JWT_TTL', 60),

    // Algoritmo de firma: HS256 (firma con una clave secreta compartida).
    'algo' => env('JWT_ALGO', 'HS256'),

    // Lista negra: permite invalidar tokens al cerrar sesión (logout).
    'blacklist_enabled' => env('JWT_BLACKLIST_ENABLED', true),

    // Segundos de tolerancia para usar un token recién invalidado (0 = ninguno).
    'blacklist_grace_period' => (int) env('JWT_BLACKLIST_GRACE_PERIOD', 0),

];
