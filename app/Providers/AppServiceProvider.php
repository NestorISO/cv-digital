<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

// Proveedor de servicios de la aplicación (incluido por Laravel).
// Sirve para configurar cosas al iniciar la aplicación. En este proyecto no se necesita nada.
class AppServiceProvider extends ServiceProvider
{
    // Registrar servicios en el contenedor de Laravel.
    public function register(): void
    {
        //
    }

    // Se ejecuta después de registrar todos los servicios.
    public function boot(): void
    {
        //
    }
}
