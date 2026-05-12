<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // GET /api/tasks
    public function index(Request $request)
    {
        $query = $request->user()->tasks()->with('categoria');

        // Filtre per categoria (Nivell 3)
        if ($request->has('categoria')) {
            $query->where('categoria_id', $request->categoria);
        }

        // Ordenació (Nivell 3)
        $order = $request->input('order', 'asc');
        if (in_array($order, ['asc', 'desc'])) {
            $query->orderBy('created_at', $order);
        }

        // Paginació (Nivell 3)
        if ($request->has('page')) {
            return response()->json([
                'success' => true,
                'data'    => $query->paginate(5),
            ], 200);
        }

        return response()->json([
            'success' => true,
            'data'    => $query->get(),
        ], 200);
    }

    // POST /api/tasks
    public function store(Request $request)
    {
        $request->validate([
            'nom'          => 'required|string',
            'categoria_id' => 'required|exists:categories,id',
        ]);

        $task = Task::create([
            'nom'          => $request->nom,
            'comentari'    => $request->comentari,
            'categoria_id' => $request->categoria_id,
            'user_id'      => $request->user()->id,
        ]);

        return response()->json([
            'success' => true,
            'data'    => $task->load('categoria'),
        ], 201);
    }

    // GET /api/tasks/{id}
    public function show(Request $request, $id)
    {
        $task = $request->user()->tasks()->with('categoria')->find($id);

        if (!$task) {
            return response()->json([
                'success' => false,
                'message' => 'Tasca no trobada',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => $task,
        ], 200);
    }

    // PUT /api/tasks/{id}
    public function update(Request $request, $id)
    {
        $task = $request->user()->tasks()->find($id);

        if (!$task) {
            return response()->json([
                'success' => false,
                'message' => 'Tasca no trobada',
            ], 404);
        }

        $request->validate([
            'nom'          => 'required|string',
            'categoria_id' => 'required|exists:categories,id',
        ]);

        $task->update([
            'nom'          => $request->nom,
            'comentari'    => $request->comentari,
            'categoria_id' => $request->categoria_id,
        ]);

        return response()->json([
            'success' => true,
            'data'    => $task->load('categoria'),
        ], 200);
    }

    // DELETE /api/tasks/{id}
    public function destroy(Request $request, $id)
    {
        $task = $request->user()->tasks()->find($id);

        if (!$task) {
            return response()->json([
                'success' => false,
                'message' => 'Tasca no trobada',
            ], 404);
        }

        $task->delete();

        return response()->json([
            'success' => true,
            'message' => 'Tasca eliminada correctament',
        ], 200);
    }
}