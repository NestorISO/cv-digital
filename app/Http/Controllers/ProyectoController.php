<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;
use Illuminate\Http\Request;

// CRUD de proyectos. Todos los controladores CRUD siguen el mismo patrón.
class ProyectoController extends Controller
{
    // Reglas de validación para crear y actualizar.
    private $reglas = [
        'nombre' => 'required|string|max:255',
        'descripcion' => 'nullable|string',
        'tecnologias' => 'nullable|string|max:255',
        'url' => 'nullable|url|max:255',
    ];

    // GET /api/proyectos  (pública) -> lista. Se puede filtrar: /api/proyectos?perfil_id=1
    public function index(Request $request)
    {
        $consulta = Proyecto::query();

        if ($request->has('perfil_id')) {
            $consulta->where('perfil_id', $request->perfil_id);
        }

        return response()->json($consulta->get());
    }

    // GET /api/proyectos/{id}  (pública) -> un registro.
    public function show($id)
    {
        return response()->json(Proyecto::findOrFail($id));
    }

    // POST /api/proyectos  (protegida) -> crear.
    public function store(Request $request)
    {
        $datos = $request->validate($this->reglas);

        // El registro se crea SIEMPRE en el perfil del usuario del token.
        // Así nadie puede crear datos en el perfil de otro integrante.
        $perfil = $this->usuarioActual()->perfil;
        $proyecto = $perfil->proyectos()->create($datos);

        return response()->json($proyecto, 201);
    }

    // PUT /api/proyectos/{id}  (protegida) -> actualizar.
    public function update(Request $request, $id)
    {
        $proyecto = Proyecto::findOrFail($id);

        // Validar la PROPIEDAD del recurso en el Back-End.
        if ($proyecto->perfil_id != $this->usuarioActual()->perfil->id) {
            return response()->json(['mensaje' => 'No tienes permiso para modificar este registro'], 403);
        }

        $datos = $request->validate($this->reglas);
        $proyecto->update($datos);

        return response()->json($proyecto);
    }

    // DELETE /api/proyectos/{id}  (protegida) -> eliminar.
    public function destroy($id)
    {
        $proyecto = Proyecto::findOrFail($id);

        if ($proyecto->perfil_id != $this->usuarioActual()->perfil->id) {
            return response()->json(['mensaje' => 'No tienes permiso para eliminar este registro'], 403);
        }

        $proyecto->delete();

        return response()->json(['mensaje' => 'Registro eliminado']);
    }
}
