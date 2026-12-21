<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Tabla "proyectos": proyectos desarrollados por cada integrante.
// Relación: un perfil tiene MUCHOS registros en esta tabla (1 a muchos).
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('proyectos', function (Blueprint $table) {
            $table->id();
            // Llave foránea hacia perfiles. Si se borra el perfil, se borran sus registros.
            $table->foreignId('perfil_id')->constrained('perfiles')->cascadeOnDelete();
            $table->string('nombre');
            $table->text('descripcion')->nullable();
            $table->string('tecnologias')->nullable();   // Ej: "HTML, CSS, JavaScript"
            $table->string('url')->nullable();           // Enlace a GitHub o demo
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('proyectos');
    }
};
