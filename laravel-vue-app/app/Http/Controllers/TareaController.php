<?php

namespace App\Http\Controllers;

use App\Models\Tarea;
use Illuminate\Http\Request;

class TareaController extends Controller
{

    public function index()
    {
        return response()->json(Tarea::all());
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'estado' => 'required|in:pendiente,completada',
            'asignado_a' => 'nullable|string|max:255',
        ]);

        $tarea = Tarea::create($validated);

        return response()->json([
            'mensaje' => 'Tarea creada exitosamente',
            'tarea' => $tarea,
        ], 201);
    }


    public function show($id)
    {
        $tarea = Tarea::find($id);

        if (!$tarea) {
            return response()->json(['mensaje' => 'Tarea no encontrada'], 404);
        }

        return response()->json($tarea);
    }

    public function update(Request $request, $id)
    {
        $tarea = Tarea::find($id);

        if (!$tarea) {
            return response()->json(['mensaje' => 'Tarea no encontrada'], 404);
        }

        $validated = $request->validate([
            'titulo' => 'sometimes|required|string|max:255',
            'descripcion' => 'sometimes|required|string',
            'estado' => 'sometimes|required|in:pendiente,completada',
            'asignado_a' => 'nullable|string|max:255',
        ]);

        $tarea->update($validated);

        return response()->json([
            'mensaje' => 'Tarea actualizada exitosamente',
            'tarea' => $tarea,
        ]);
    }


    public function destroy($id)
    {
        $tarea = Tarea::find($id);

        if (!$tarea) {
            return response()->json(['mensaje' => 'Tarea no encontrada'], 404);
        }

        $tarea->delete();

        return response()->json(['mensaje' => 'Tarea eliminada exitosamente']);
    }
}
