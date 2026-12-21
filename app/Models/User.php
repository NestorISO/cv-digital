<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;

// Modelo User: representa la tabla "users" (las cuentas para iniciar sesión).
// Implementa JWTSubject para que la librería JWT pueda crear tokens para este usuario.
class User extends Authenticatable implements JWTSubject
{
    // Campos que se pueden llenar con create() o update().
    protected $fillable = ['name', 'email', 'password'];

    // Campos que NUNCA se envían en las respuestas JSON.
    protected $hidden = ['password', 'remember_token'];

    // 'hashed': Laravel guarda la contraseña encriptada (bcrypt), nunca en texto plano.
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relación 1 a 1: un usuario tiene un perfil.
    public function perfil()
    {
        return $this->hasOne(Perfil::class);
    }

    // --- Métodos que exige JWTSubject ---

    // Dato que identifica al usuario dentro del token (su id).
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    // Datos extra que se quieran guardar en el token (ninguno).
    public function getJWTCustomClaims()
    {
        return [];
    }
}
