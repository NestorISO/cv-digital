<?php

use Illuminate\Support\Facades\Route;

// El Front-End son archivos HTML estáticos dentro de /public.
// Si alguien entra a la raíz del sitio, lo enviamos a la página de inicio.
Route::get('/', function () {
    return redirect('/index.html');
});
