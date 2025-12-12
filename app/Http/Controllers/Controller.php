<?php

namespace App\Http\Controllers;

abstract class Controller
{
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
            'priority' => 'nullable|in:low,medium,high'
        ]);
        $task->update($data);
        return redirect()->route('tasks.index')->with('success','Tarea actualizada');
    }

    public function toggle(Task $task)
    {
        $this->authorize('update', $task);
        if ($task->completed_at) {
            $task->update(['completed_at' => null]);
        } else {
            $task->update(['completed_at' => now()]);
        }
        return redirect()->route('tasks.index');
    }

}
