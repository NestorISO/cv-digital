<?php

namespace App\Http\Controllers;

use App\Models\Habilidad;
use Illuminate\Http\Request;

// CRUD de habilidades. Todos los controladores CRUD siguen el mismo patrón.
class HabilidadController extends Controller
{
    // Reglas de validación para crear y actualizar.
    private $reglas = [
        'nombre' => 'required|string|max:255',
        'nivel' => 'nullable|in:Básico,Intermedio,Avanzado',
    ];

    // GET /api/habilidades  (pública) -> lista. Se puede filtrar: /api/habilidades?perfil_id=1
    public function index(Request $request)
    {
        $consulta = Habilidad::query();

        if ($request->has('perfil_id')) {
            $consulta->where('perfil_id', $request->perfil_id);
        }

        return response()->json($consulta->get());
    }

    // GET /api/habilidades/{id}  (pública) -> un registro.
    public function show($id)
    {
        return response()->json(Habilidad::findOrFail($id));
    }

    // POST /api/habilidades  (protegida) -> crear.
    public function store(Request $request)
    {
        $datos = $request->validate($this->reglas);

        // El registro se crea SIEMPRE en el perfil del usuario del token.
        // Así nadie puede crear datos en el perfil de otro integrante.
        $perfil = $this->usuarioActual()->perfil;
        $habilidad = $perfil->habilidades()->create($datos);

        return response()->json($habilidad, 201);
    }

    // PUT /api/habilidades/{id}  (protegida) -> actualizar.
    public function update(Request $request, $id)
    {
        $habilidad = Habilidad::findOrFail($id);

        // Validar la PROPIEDAD del recurso en el Back-End.
        if ($habilidad->perfil_id != $this->usuarioActual()->perfil->id) {
            return response()->json(['mensaje' => 'No tienes permiso para modificar este registro'], 403);
        }

        $datos = $request->validate($this->reglas);
        $habilidad->update($datos);

        return response()->json($habilidad);
    }

    // DELETE /api/habilidades/{id}  (protegida) -> eliminar.
    public function destroy($id)
    {
        $habilidad = Habilidad::findOrFail($id);

        if ($habilidad->perfil_id != $this->usuarioActual()->perfil->id) {
            return response()->json(['mensaje' => 'No tienes permiso para eliminar este registro'], 403);
        }

        $habilidad->delete();

        return response()->json(['mensaje' => 'Registro eliminado']);
    }
}
