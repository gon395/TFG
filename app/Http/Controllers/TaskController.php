<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class TaskController extends Controller
{
    // Listar tareas
    public function index()
    {
        // Mostrar solo las tareas del usuario autenticado
        $tasks = auth()->user()->tasks()->latest()->get();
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

    $data['user_id'] = auth()->id();

    Task::create($data);

    return redirect()->route('tasks.index')->with('success', 'Tarea creada correctamente.');
    }

    public function edit(Task $task)
    {
        $this->authorize('view', $task);
        return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, Task $task)
    {
        $this->authorize('update', $task);

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_at' => 'nullable|date',
            'priority' => 'nullable|in:low,medium,high',
        ]);

        $task->update($data);

        return redirect()->route('tasks.index')->with('success', 'Tarea actualizada correctamente.');
    }
                    
    public function toggle(Task $task)
    {
        $this->authorize('update', $task);

        if ($task->completed_at) {
            $task->update(['completed_at' => null]);
        } else {
            $task->update(['completed_at' => now()]);
        }

        return redirect()->route('tasks.index')->with('success', 'Estado de la tarea actualizado.');
    }

    public function destroy(Task $task)
    {
        $this->authorize('delete', $task);
        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'Tarea eliminada.');
    }   
}