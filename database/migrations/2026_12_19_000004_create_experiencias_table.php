<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Tabla "experiencias": experiencia laboral de cada integrante.
// Relación: un perfil tiene MUCHOS registros en esta tabla (1 a muchos).
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('experiencias', function (Blueprint $table) {
            $table->id();
            // Llave foránea hacia perfiles. Si se borra el perfil, se borran sus registros.
            $table->foreignId('perfil_id')->constrained('perfiles')->cascadeOnDelete();
            $table->string('cargo');
            $table->string('empresa');
            $table->string('periodo')->nullable();       // Ej: "2024 - 2025"
            $table->text('descripcion')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('experiencias');
    }
};
