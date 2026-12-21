<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Modelo Proyecto: representa la tabla "proyectos".
class Proyecto extends Model
{
    protected $table = 'proyectos';

    protected $fillable = ['perfil_id', 'nombre', 'descripcion', 'tecnologias', 'url'];

    // Relación inversa: cada registro pertenece a un perfil.
    public function perfil()
    {
        return $this->belongsTo(Perfil::class);
    }
}
