<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Gestor de tareas - TFG</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CDN para ir rápido -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('tasks.index') }}">
            Gestor de Tareas - TFG
        </a>
    </div>
</nav>

<div class="container">
@extends('layouts.app')

@section('title', 'Tus tareas')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">Tus tareas</h1>
    <div>
        @auth
            <span class="me-3">Hola, {{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}" style="display:inline">
                @csrf
                <button class="btn btn-outline-secondary btn-sm">Cerrar sesión</button>
            </form>
        @endauth
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<!-- Formulario creación -->
<div class="card mb-4">
    <div class="card-header">Crear nueva tarea</div>
    <div class="card-body">
        <form action="{{ route('tasks.store') }}" method="POST">
            @csrf

            <div class="row g-2">
                <div class="col-md-5">
                    <label class="form-label">Título</label>
                    <input type="text" name="title" value="{{ old('title') }}" class="form-control @error('title') is-invalid @enderror" required>
                    @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-5">
                    <label class="form-label">Descripción</label>
                    <input type="text" name="description" value="{{ old('description') }}" class="form-control @error('description') is-invalid @enderror" placeholder="Opcional">
                    @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-2">
                    <label class="form-label">&nbsp;</label>
                    <button class="btn btn-primary w-100">Crear</button>
                </div>
            </div>

            <div class="row g-2 mt-2">
                <div class="col-md-4">
                    <label class="form-label">Fecha límite</label>
                    <input type="datetime-local" name="due_at" value="{{ old('due_at') }}" class="form-control">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Prioridad</label>
                    <select name="priority" class="form-select">
                        <option value="low" {{ old('priority')=='low' ? 'selected' : '' }}>Baja</option>
                        <option value="medium" {{ old('priority', 'medium')=='medium' ? 'selected' : '' }}>Media</option>
                        <option value="high" {{ old('priority')=='high' ? 'selected' : '' }}>Alta</option>
                    </select>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Estadísticas rápidas -->
<div class="mb-3">
    <div class="d-flex gap-3">
        <div class="badge bg-secondary">Total: {{ $tasks->count() }}</div>
        <div class="badge bg-success">Completadas: {{ $tasks->where('completed_at','!=',null)->count() }}</div>
        <div class="badge bg-warning text-dark">Pendientes: {{ $tasks->where('completed_at',null)->count() }}</div>
    </div>
</div>

<!-- Listado de tareas -->
@if($tasks->count())
    <ul class="list-group">
        @foreach($tasks as $task)
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <div class="me-3" style="flex:1">
                    <div class="d-flex align-items-center">
                        @if($task->completed_at)
                            <h5 class="mb-0 me-2 text-decoration-line-through">{{ $task->title }}</h5>
                        @else
                            <h5 class="mb-0 me-2">{{ $task->title }}</h5>
                        @endif

                        <small class="text-muted ms-2">· Prioridad: {{ ucfirst($task->priority) }}</small>
                    </div>

                    @if($task->due_at)
                        <div><small class="text-muted">Vence: {{ \Carbon\Carbon::parse($task->due_at)->format('d/m/Y H:i') }}</small></div>
                    @endif

                    @if($task->description)
                        <div class="mt-1">{{ $task->description }}</div>
                    @endif
                </div>

                <div class="d-flex gap-2 align-items-center">
                    <!-- Editar -->
                    <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-outline-primary">Editar</a>

                    <!-- Toggle completada -->
                    <form action="{{ route('tasks.toggle', $task) }}" method="POST" style="display:inline">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-secondary">
                            {{ $task->completed_at ? 'Desmarcar' : 'Marcar' }}
                        </button>
                    </form>

                    <!-- Eliminar -->
                    <form action="{{ route('tasks.destroy', $task) }}" method="POST" onsubmit="return confirm('¿Eliminar tarea?');" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Eliminar</button>
                    </form>
                </div>
            </li>
        @endforeach
    </ul>
@else
    <div class="alert alert-info">No tienes tareas todavía. Crea la primera arriba.</div>
@endif

@endsection

</div>

</body>
</html>
