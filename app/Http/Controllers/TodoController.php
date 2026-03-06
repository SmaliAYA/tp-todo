<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    // GET /api/todos
    public function index()
    {
        $todos = Todo::all();

        return response()->json([
            'message' => 'Liste des tâches récupérée avec succès',
            'data' => $todos
        ], 200);
    }

    // POST /api/todos
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'completed' => 'nullable|boolean',
            'priority' => 'nullable|in:low,medium,high',
        ]);

        $todo = Todo::create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'completed' => $validated['completed'] ?? false,
            'priority' => $validated['priority'] ?? 'low',
        ]);

        return response()->json([
            'message' => 'Tâche créée avec succès',
            'data' => $todo
        ], 201);
    }

    // GET /api/todos/{id}
    public function show(string $id)
    {
        $todo = Todo::find($id);

        if (!$todo) {
            return response()->json([
                'message' => 'Tâche non trouvée',
                'data' => null
            ], 404);
        }

        return response()->json([
            'message' => 'Tâche récupérée avec succès',
            'data' => $todo
        ], 200);
    }

    // PUT /api/todos/{id}
    public function update(Request $request, string $id)
    {
        $todo = Todo::find($id);

        if (!$todo) {
            return response()->json([
                'message' => 'Tâche non trouvée',
                'data' => null
            ], 404);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'completed' => 'required|boolean',
            'priority' => 'required|in:low,medium,high',
        ]);

        $todo->update($validated);

        return response()->json([
            'message' => 'Tâche mise à jour avec succès',
            'data' => $todo
        ], 200);
    }

    // DELETE /api/todos/{id}
    public function destroy(string $id)
    {
        $todo = Todo::find($id);

        if (!$todo) {
            return response()->json([
                'message' => 'Tâche non trouvée',
                'data' => null
            ], 404);
        }

        $todo->delete();

        return response()->json([
            'message' => 'Tâche supprimée avec succès',
            'data' => null
        ], 204);
    }

    // PATCH /api/todos/{id}/complete
    public function complete(string $id)
    {
        $todo = Todo::find($id);

        if (!$todo) {
            return response()->json([
                'message' => 'Tâche non trouvée',
                'data' => null
            ], 404);
        }

        $todo->completed = true;
        $todo->save();

        return response()->json([
            'message' => 'Tâche marquée comme complétée',
            'data' => $todo
        ], 200);
    }
}