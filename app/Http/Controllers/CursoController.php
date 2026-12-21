<?php

namespace App\Http\Controllers;

use App\Models\Curso;
use Illuminate\Http\Request;

// CRUD de cursos. Todos los controladores CRUD siguen el mismo patrón.
class CursoController extends Controller
{
    // Reglas de validación para crear y actualizar.
    private $reglas = [
        'nombre' => 'required|string|max:255',
        'institucion' => 'nullable|string|max:255',
        'anio' => 'nullable|integer|min:1950|max:2100',
    ];

    // GET /api/cursos  (pública) -> lista. Se puede filtrar: /api/cursos?perfil_id=1
    public function index(Request $request)
    {
        $consulta = Curso::query();

        if ($request->has('perfil_id')) {
            $consulta->where('perfil_id', $request->perfil_id);
        }

        return response()->json($consulta->get());
    }

    // GET /api/cursos/{id}  (pública) -> un registro.
    public function show($id)
    {
        return response()->json(Curso::findOrFail($id));
    }

    // POST /api/cursos  (protegida) -> crear.
    public function store(Request $request)
    {
        $datos = $request->validate($this->reglas);

        // El registro se crea SIEMPRE en el perfil del usuario del token.
        // Así nadie puede crear datos en el perfil de otro integrante.
        $perfil = $this->usuarioActual()->perfil;
        $curso = $perfil->cursos()->create($datos);

        return response()->json($curso, 201);
    }

    // PUT /api/cursos/{id}  (protegida) -> actualizar.
    public function update(Request $request, $id)
    {
        $curso = Curso::findOrFail($id);

        // Validar la PROPIEDAD del recurso en el Back-End.
        if ($curso->perfil_id != $this->usuarioActual()->perfil->id) {
            return response()->json(['mensaje' => 'No tienes permiso para modificar este registro'], 403);
        }

        $datos = $request->validate($this->reglas);
        $curso->update($datos);

        return response()->json($curso);
    }

    // DELETE /api/cursos/{id}  (protegida) -> eliminar.
    public function destroy($id)
    {
        $curso = Curso::findOrFail($id);

        if ($curso->perfil_id != $this->usuarioActual()->perfil->id) {
            return response()->json(['mensaje' => 'No tienes permiso para eliminar este registro'], 403);
        }

        $curso->delete();

        return response()->json(['mensaje' => 'Registro eliminado']);
    }
}
