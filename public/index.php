<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Si la aplicación está en modo mantenimiento, se carga ese archivo...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Carga el autoloader de Composer (permite usar las clases sin hacer require)...
require __DIR__.'/../vendor/autoload.php';

// Inicia Laravel y procesa la petición HTTP...
/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

$app->handleRequest(Request::capture());
