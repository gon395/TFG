@extends('layouts.app')

@section('title', 'Editar tarea')

@section('content')
<div class="mb-4">
    <h1 class="h3">Editar tarea</h1>
    <a href="{{ route('tasks.index') }}" class="btn btn-sm btn-outline-secondary mt-2">Volver a tareas</a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('tasks.update', $task) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Título</label>
                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                       value="{{ old('title', $task->title) }}" required>
                @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Descripción</label>
                <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="3">{{ old('description', $task->description) }}</textarea>
                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="row g-2">
                <div class="col-md-6">
                    <label class="form-label">Fecha límite</label>
                    <input type="datetime-local" name="due_at" class="form-control"
                           value="{{ old('due_at', optional($task->due_at)->format('Y-m-d\TH:i')) }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Prioridad</label>
                    <select name="priority" class="form-select">
                        <option value="low" {{ old('priority', $task->priority) == 'low' ? 'selected' : '' }}>Baja</option>
                        <option value="medium" {{ old('priority', $task->priority ?? 'medium') == 'medium' ? 'selected' : '' }}>Media</option>
                        <option value="high" {{ old('priority', $task->priority) == 'high' ? 'selected' : '' }}>Alta</option>
                    </select>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button class="btn btn-primary">Guardar cambios</button>

                <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary">Cancelar</a>

                <form action="{{ route('tasks.destroy', $task) }}" method="POST" onsubmit="return confirm('¿Eliminar esta tarea?');" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger">Eliminar</button>
                </form>
            </div>
        </form>
    </div>
</div>
@endsection
