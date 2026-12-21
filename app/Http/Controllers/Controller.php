<?php

namespace App\Http\Controllers;

use App\Models\User;
use PHPOpenSourceSaver\JWTAuth\JWTGuard;

// Controlador base: todos los controladores heredan de esta clase.
// Aquí dejamos funciones de ayuda que usan varios controladores.
abstract class Controller
{
    // Devuelve el "guard" de la API (el sistema de autenticación JWT).
    // El comentario @var le indica a VS Code de qué tipo es, para que reconozca
    // métodos como attempt(), logout() o getTTL().
    protected function guardJwt(): JWTGuard
    {
        /** @var JWTGuard $guard */
        $guard = auth('api');

        return $guard;
    }

    // Devuelve el usuario dueño del token JWT que viene en la petición.
    protected function usuarioActual(): User
    {
        /** @var User $usuario */
        $usuario = $this->guardJwt()->user();

        return $usuario;
    }
}
