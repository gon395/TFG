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
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-header">
            Crear nueva tarea
        </div>
        <div class="card-body">
            <form action="{{ route('tasks.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Título</label>
                    <input type="text" name="title" class="form-control" required>
                    @error('title')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Descripción</label>
                    <textarea name="description" class="form-control" rows="2"></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Fecha límite</label>
                    <input type="datetime-local" name="due_at" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Prioridad</label>
                    <select name="priority" class="form-select">
                        <option value="medium" selected>Media</option>
                        <option value="low">Baja</option>
                        <option value="high">Alta</option>
                    </select>
                </div>

                <button class="btn btn-primary" type="submit">Guardar tarea</button>
            </form>
        </div>
    </div>

    <h2 class="mb-3">Listado de tareas</h2>

    @if($tasks->count())
        <ul class="list-group mb-4">
            @foreach($tasks as $task)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <strong>{{ $task->title }}</strong>
                        @if($task->due_at)
                            <div class="small text-muted">
                                Vence: {{ $task->due_at->format('d/m/Y H:i') }}
                            </div>
                        @endif
                        @if($task->description)
                            <div>{{ $task->description }}</div>
                        @endif
                        <span class="badge bg-secondary mt-1">
                            Prioridad: {{ $task->priority }}
                        </span>
                    </div>
                    <form action="{{ route('tasks.destroy', $task) }}" method="POST"
                          onsubmit="return confirm('¿Seguro que quieres eliminar esta tarea?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Eliminar</button>
                    </form>
                </li>
            @endforeach
        </ul>
    @else
        <p>No hay tareas todavía. Crea la primera arriba 👆</p>
    @endif
</div>

</body>
</html>
