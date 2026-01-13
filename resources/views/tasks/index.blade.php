@extends('layouts.app')

@section('titulo', 'Listado de Tareas')

@section('contenido')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Mis Tareas</h1>
            <a href="{{ route('tasks.create') }}" class="btn btn-dark">
                + Nueva Tarea
            </a>
        </div>

        @if($tasks->count() > 0)
            <div class="row">
                @foreach($tasks as $task)
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card h-100 {{ $task->estado === 'completada' ? 'border-success' : '' }}">
                            <div class="card-body">
                                <h5 class="card-title {{ $task->estado === 'completada' ? 'task-completada text-success' : '' }}">
                                    {{ $task->titulo }}
                                </h5>

                                @if($task->descripcion)
                                    <p class="card-text text-muted">
                                        {{ Str::limit($task->descripcion, 100) }}
                                    </p>
                                @endif

                                <span class="badge {{ $task->estado === 'completada' ? 'bg-success' : 'bg-warning text-dark' }}">
                                    {{ ucfirst($task->estado) }}
                                </span>
                            </div>

                            <div class="card-footer bg-transparent">
                                <small class="text-muted">
                                    Creada: {{ $task->created_at->format('d/m/Y H:i') }}
                                </small>

                                <div class="mt-2 d-flex gap-1 flex-wrap">
                                    <form action="{{ route('tasks.toggle', $task) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-toggle {{ $task->estado === 'completada' ? 'btn-outline-secondary' : 'btn-outline-success' }}">
                                            {{ $task->estado === 'completada' ? 'Reabrir' : 'Completar' }}
                                        </button>
                                    </form>

                                    <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-outline-primary">
                                        Editar
                                    </a>

                                    <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Seguro que quieres eliminar esta tarea?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            Eliminar
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-4 text-center text-muted">
                <p>
                    Total: {{ $tasks->count() }} tareas |
                    Pendientes: {{ $tasks->where('estado', 'pendiente')->count() }} |
                    Completadas: {{ $tasks->where('estado', 'completada')->count() }}
                </p>
            </div>
        @else
            <div class="text-center py-5">
                <h4 class="text-muted">No hay tareas</h4>
                <p class="text-muted">Añade una tarea para comenzar.</p>
            </div>
        @endif
    </div>
</div>
@endsection
