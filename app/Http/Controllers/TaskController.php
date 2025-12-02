<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // Listar tareas
    public function index()
    {
        $tasks = Task::orderByDesc('created_at')->get();

        return view('tasks.index', compact('tasks'));
    }

    // Crear nueva tarea
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_at' => 'nullable|date',
            'priority' => 'nullable|in:low,medium,high',
        ]);

        Task::create($data);

        return redirect()->route('tasks.index')->with('success', 'Tarea creada correctamente.');
    }

    // Eliminar tarea
    public function destroy(Task $task)
    {
        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'Tarea eliminada.');
    }
}
