<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

// Seeder: carga los 3 usuarios iniciales con sus perfiles y datos de prueba.
// Se ejecuta con: php artisan db:seed
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Si ya existen usuarios, no hacemos nada.
        // Así, al reiniciar Docker no se duplican datos ni se borran los cambios.
        if (User::count() > 0) {
            return;
        }

        // ========== >>> CAMBIA AQUÍ TUS DATOS PERSONALES <<< ==========
        $miCorreo = 'nestor.aliaga@alumnos.upla.cl';      // correo para iniciar sesión y de contacto
        $miTelefono = '+56 9 5918 1135';        // teléfono que se muestra en el perfil
        $miContrasena = 'Nes2026!';          // contraseña para iniciar sesión
        // ===============================================================

        // ---------- Integrante 1 ----------
        $usuario1 = User::create([
            'name' => 'Néstor Aliaga',
            'email' => $miCorreo,
            'password' => Hash::make($miContrasena),
        ]);

        $perfil1 = $usuario1->perfil()->create([
            'nombre_completo' => 'Néstor Aliaga',
            'titulo' => 'Estudiante de Informática',
            'descripcion' => 'Desarrollador web en formación, con interés en el back-end con PHP y Laravel y en proyectos con microcontroladores.',
            'foto' => 'img/integrante1.svg',
            'formacion' => "Bachiller - Programación Web (2026)\nEnseñanza Media completa",
            'email_contacto' => $miCorreo,
            'telefono' => $miTelefono,
        ]);

        $perfil1->cursos()->create(['nombre' => 'Programación Web con Laravel', 'institucion' => 'Universidad', 'anio' => 2026]);
        $perfil1->cursos()->create(['nombre' => 'Bases de Datos Relacionales', 'institucion' => 'Universidad', 'anio' => 2026]);
        $perfil1->habilidades()->create(['nombre' => 'PHP', 'nivel' => 'Intermedio']);
        $perfil1->habilidades()->create(['nombre' => 'Laravel', 'nivel' => 'Intermedio']);
        $perfil1->habilidades()->create(['nombre' => 'MySQL', 'nivel' => 'Intermedio']);
        $perfil1->habilidades()->create(['nombre' => 'JavaScript', 'nivel' => 'Básico']);
        $perfil1->proyectos()->create([
            'nombre' => 'FerreSys',
            'descripcion' => 'Sistema web de ventas para una ferretería con conexión a base de datos.',
            'tecnologias' => 'PHP, MySQL, HTML, CSS',
            'url' => null,
        ]);
        $perfil1->proyectos()->create([
            'nombre' => 'Sistema de monitoreo con ESP32',
            'descripcion' => 'Monitoreo con 4 sensores conectados a un microcontrolador ESP32.',
            'tecnologias' => 'ESP32, C++',
            'url' => null,
        ]);

        // ---------- Integrante 2 ----------
        $usuario2 = User::create([
            'name' => 'Camila Rojas',
            'email' => 'camila@alumnos.upla.cl',
            'password' => Hash::make('Camila2026!'),
        ]);

        $perfil2 = $usuario2->perfil()->create([
            'nombre_completo' => 'Camila Rojas',
            'titulo' => 'Desarrolladora Front-End',
            'descripcion' => 'Me enfoco en crear interfaces ordenadas, accesibles y adaptables a cualquier pantalla.',
            'foto' => 'img/integrante2.svg',
            'formacion' => "Bachiller - Programación Web (2026)",
            'email_contacto' => 'camila@cvdigital.cl',
            'telefono' => '+56 9 2222 2222',
        ]);

        $perfil2->cursos()->create(['nombre' => 'Diseño Web Responsivo', 'institucion' => 'Universidad', 'anio' => 2025]);
        $perfil2->habilidades()->create(['nombre' => 'HTML y CSS', 'nivel' => 'Avanzado']);
        $perfil2->habilidades()->create(['nombre' => 'JavaScript', 'nivel' => 'Intermedio']);
        $perfil2->experiencias()->create([
            'cargo' => 'Práctica en desarrollo web',
            'empresa' => 'Empresa de ejemplo',
            'periodo' => '2025',
            'descripcion' => 'Maquetación de páginas institucionales.',
        ]);
        $perfil2->proyectos()->create([
            'nombre' => 'Landing page de una cafetería',
            'descripcion' => 'Página informativa adaptable a celulares.',
            'tecnologias' => 'HTML, CSS',
            'url' => null,
        ]);

        // ---------- Integrante 3 ----------
        $usuario3 = User::create([
            'name' => 'Diego Fuentes',
            'email' => 'diego@alumnos.upla.cl',
            'password' => Hash::make('Diego2026!'),
        ]);

        $perfil3 = $usuario3->perfil()->create([
            'nombre_completo' => 'Diego Fuentes',
            'titulo' => 'Desarrollador Back-End',
            'descripcion' => 'Me interesa el diseño de bases de datos y la construcción de APIs.',
            'foto' => 'img/integrante3.svg',
            'formacion' => "Bachiller - Programación Web (2026)",
            'email_contacto' => 'diego@cvdigital.cl',
            'telefono' => '+56 9 3333 3333',
        ]);

        $perfil3->cursos()->create(['nombre' => 'Introducción a Docker', 'institucion' => 'Curso en línea', 'anio' => 2026]);
        $perfil3->habilidades()->create(['nombre' => 'SQL', 'nivel' => 'Intermedio']);
        $perfil3->habilidades()->create(['nombre' => 'Docker', 'nivel' => 'Básico']);
        $perfil3->proyectos()->create([
            'nombre' => 'API de inventario',
            'descripcion' => 'API REST para registrar productos y stock.',
            'tecnologias' => 'Laravel, MySQL',
            'url' => null,
        ]);
    }
}
