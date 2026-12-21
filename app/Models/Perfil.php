<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Modelo Perfil: representa la tabla "perfiles".
class Perfil extends Model
{
    // Indicamos el nombre de la tabla porque Laravel pluraliza en inglés ("perfils").
    protected $table = 'perfiles';

    protected $fillable = [
        'user_id', 'nombre_completo', 'titulo', 'descripcion',
        'foto', 'formacion', 'email_contacto', 'telefono',
    ];

    // Relación inversa: el perfil pertenece a un usuario.
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relaciones 1 a muchos: un perfil tiene muchos cursos, habilidades, etc.
    public function cursos()
    {
        return $this->hasMany(Curso::class);
    }

    public function habilidades()
    {
        return $this->hasMany(Habilidad::class);
    }

    public function experiencias()
    {
        return $this->hasMany(Experiencia::class);
    }

    public function proyectos()
    {
        return $this->hasMany(Proyecto::class);
    }
}
