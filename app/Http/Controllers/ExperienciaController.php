<?php

namespace App\Http\Controllers;

use App\Models\Experiencia;
use Illuminate\Http\Request;

// CRUD de experiencias. Todos los controladores CRUD siguen el mismo patrón.
class ExperienciaController extends Controller
{
    // Reglas de validación para crear y actualizar.
    private $reglas = [
        'cargo' => 'required|string|max:255',
        'empresa' => 'required|string|max:255',
        'periodo' => 'nullable|string|max:100',
        'descripcion' => 'nullable|string',
    ];

    // GET /api/experiencias  (pública) -> lista. Se puede filtrar: /api/experiencias?perfil_id=1
    public function index(Request $request)
    {
        $consulta = Experiencia::query();

        if ($request->has('perfil_id')) {
            $consulta->where('perfil_id', $request->perfil_id);
        }

        return response()->json($consulta->get());
    }

    // GET /api/experiencias/{id}  (pública) -> un registro.
    public function show($id)
    {
        return response()->json(Experiencia::findOrFail($id));
    }

    // POST /api/experiencias  (protegida) -> crear.
    public function store(Request $request)
    {
        $datos = $request->validate($this->reglas);

        // El registro se crea SIEMPRE en el perfil del usuario del token.
        // Así nadie puede crear datos en el perfil de otro integrante.
        $perfil = $this->usuarioActual()->perfil;
        $experiencia = $perfil->experiencias()->create($datos);

        return response()->json($experiencia, 201);
    }

    // PUT /api/experiencias/{id}  (protegida) -> actualizar.
    public function update(Request $request, $id)
    {
        $experiencia = Experiencia::findOrFail($id);

        // Validar la PROPIEDAD del recurso en el Back-End.
        if ($experiencia->perfil_id != $this->usuarioActual()->perfil->id) {
            return response()->json(['mensaje' => 'No tienes permiso para modificar este registro'], 403);
        }

        $datos = $request->validate($this->reglas);
        $experiencia->update($datos);

        return response()->json($experiencia);
    }

    // DELETE /api/experiencias/{id}  (protegida) -> eliminar.
    public function destroy($id)
    {
        $experiencia = Experiencia::findOrFail($id);

        if ($experiencia->perfil_id != $this->usuarioActual()->perfil->id) {
            return response()->json(['mensaje' => 'No tienes permiso para eliminar este registro'], 403);
        }

        $experiencia->delete();

        return response()->json(['mensaje' => 'Registro eliminado']);
    }
}
