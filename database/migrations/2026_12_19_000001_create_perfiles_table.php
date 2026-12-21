<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Tabla "perfiles": la información principal del currículum de cada integrante.
// Relación: un usuario tiene UN perfil (1 a 1).
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('perfiles', function (Blueprint $table) {
            $table->id();
            // Llave foránea hacia users. unique() asegura que cada usuario tenga solo un perfil.
            // cascadeOnDelete(): si se borra el usuario, se borra su perfil.
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->string('nombre_completo');
            $table->string('titulo')->nullable();          // Ej: "Técnico en Informática"
            $table->text('descripcion')->nullable();       // Presentación profesional
            $table->string('foto')->nullable();            // Ruta o URL de la fotografía
            $table->text('formacion')->nullable();         // Formación académica (una por línea)
            $table->string('email_contacto')->nullable();
            $table->string('telefono')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('perfiles');
    }
};
