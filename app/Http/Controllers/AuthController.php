<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

// Controlador de autenticación: login, logout y datos del usuario conectado.
// Usamos el guard 'api', que está configurado con el driver 'jwt' (config/auth.php).
// guardJwt() y usuarioActual() están definidas en Controller.php.
class AuthController extends Controller
{
    // POST /api/login
    public function login(Request $request)
    {
        // 1. Validar que vengan el correo y la contraseña.
        $credenciales = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        // 2. attempt() busca el usuario, compara la contraseña con el hash
        //    y, si es correcta, devuelve un token JWT. Si no, devuelve false.
        $token = $this->guardJwt()->attempt($credenciales);

        if (! $token) {
            return response()->json(['mensaje' => 'Correo o contraseña incorrectos'], 401);
        }

        // 3. Devolver el token al Front-End.
        return response()->json([
            'token' => $token,
            'tipo' => 'bearer',
            'expira_en_segundos' => $this->guardJwt()->getTTL() * 60,
            'usuario' => $this->usuarioActual(),
        ]);
    }

    // POST /api/logout  (protegida)
    public function logout()
    {
        // Invalida el token: lo agrega a la "lista negra" (blacklist),
        // así ya no se puede volver a usar aunque no haya expirado.
        $this->guardJwt()->logout();

        return response()->json(['mensaje' => 'Sesión cerrada correctamente']);
    }

    // GET /api/me  (protegida)
    public function me()
    {
        $usuario = $this->usuarioActual();

        // Cargamos el perfil del usuario con todas sus relaciones.
        $usuario->load('perfil.cursos', 'perfil.habilidades', 'perfil.experiencias', 'perfil.proyectos');

        return response()->json($usuario);
    }
}
