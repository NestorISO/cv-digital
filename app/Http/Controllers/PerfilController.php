<?php

namespace App\Http\Controllers;

use App\Models\Perfil;
use Illuminate\Http\Request;

class PerfilController extends Controller
{
    // GET /api/perfiles  (pública) -> lista de los perfiles para la página de inicio.
    public function index()
    {
        $perfiles = Perfil::all();

        return response()->json($perfiles);
    }

    // GET /api/perfiles/{id}  (pública) -> un perfil con todo su currículum.
    public function show($id)
    {
        // findOrFail: si el id no existe, Laravel responde 404 automáticamente.
        $perfil = Perfil::with(['cursos', 'habilidades', 'experiencias', 'proyectos'])->findOrFail($id);

        return response()->json($perfil);
    }

    // PUT /api/perfiles/{id}  (protegida) -> actualizar el perfil propio.
    public function update(Request $request, $id)
    {
        $perfil = Perfil::findOrFail($id);

        // Validar la PROPIEDAD: el perfil debe pertenecer al usuario del token.
        if ($perfil->user_id != $this->usuarioActual()->id) {
            return response()->json(['mensaje' => 'No puedes modificar el perfil de otro integrante'], 403);
        }

        $datos = $request->validate([
            'nombre_completo' => 'required|string|max:255',
            'titulo' => 'nullable|string|max:255',
            'descripcion' => 'nullable|string',
            'foto' => 'nullable|string|max:255',
            'formacion' => 'nullable|string',
            'email_contacto' => 'nullable|email|max:255',
            'telefono' => 'nullable|string|max:50',
        ]);

        $perfil->update($datos);

        return response()->json($perfil);
    }
}
