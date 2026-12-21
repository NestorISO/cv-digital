<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Modelo Experiencia: representa la tabla "experiencias".
class Experiencia extends Model
{
    protected $table = 'experiencias';

    protected $fillable = ['perfil_id', 'cargo', 'empresa', 'periodo', 'descripcion'];

    // Relación inversa: cada registro pertenece a un perfil.
    public function perfil()
    {
        return $this->belongsTo(Perfil::class);
    }
}
