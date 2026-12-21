<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Tabla "habilidades": habilidades técnicas de cada integrante.
// Relación: un perfil tiene MUCHOS registros en esta tabla (1 a muchos).
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('habilidades', function (Blueprint $table) {
            $table->id();
            // Llave foránea hacia perfiles. Si se borra el perfil, se borran sus registros.
            $table->foreignId('perfil_id')->constrained('perfiles')->cascadeOnDelete();
            $table->string('nombre');                    // Ej: "PHP", "Laravel"
            $table->string('nivel')->nullable();         // Básico, Intermedio o Avanzado
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('habilidades');
    }
};
