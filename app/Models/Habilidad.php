<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Modelo Habilidad: representa la tabla "habilidades".
class Habilidad extends Model
{
    protected $table = 'habilidades';

    protected $fillable = ['perfil_id', 'nombre', 'nivel'];

    // Relación inversa: cada registro pertenece a un perfil.
    public function perfil()
    {
        return $this->belongsTo(Perfil::class);
    }
}
