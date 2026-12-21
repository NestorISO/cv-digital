<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Modelo Curso: representa la tabla "cursos".
class Curso extends Model
{
    protected $table = 'cursos';

    protected $fillable = ['perfil_id', 'nombre', 'institucion', 'anio'];

    // Relación inversa: cada registro pertenece a un perfil.
    public function perfil()
    {
        return $this->belongsTo(Perfil::class);
    }
}
