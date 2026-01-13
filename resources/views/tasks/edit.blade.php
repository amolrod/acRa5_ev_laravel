@extends('layouts.app')

@section('titulo', 'Editar Tarea')

@section('contenido')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">Editar Tarea</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('tasks.update', $task) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="titulo" class="form-label">
                            Titulo <span class="text-danger">*</span>
                        </label>
                        <input
                            type="text"
                            class="form-control @error('titulo') is-invalid @enderror"
                            id="titulo"
                            name="titulo"
                            value="{{ old('titulo', $task->titulo) }}"
                            maxlength="255"
                            required
                            autofocus
                        >
                        @error('titulo')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                        <div class="form-text">Maximo 255 caracteres</div>
                    </div>

                    <div class="mb-3">
                        <label for="descripcion" class="form-label">
                            Descripcion <span class="text-muted">(opcional)</span>
                        </label>
                        <textarea
                            class="form-control @error('descripcion') is-invalid @enderror"
                            id="descripcion"
                            name="descripcion"
                            rows="4"
                        >{{ old('descripcion', $task->descripcion) }}</textarea>
                        @error('descripcion')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="estado" class="form-label">Estado</label>
                        <select class="form-select" id="estado" name="estado">
                            <option value="pendiente" {{ old('estado', $task->estado) === 'pendiente' ? 'selected' : '' }}>
                                Pendiente
                            </option>
                            <option value="completada" {{ old('estado', $task->estado) === 'completada' ? 'selected' : '' }}>
                                Completada
                            </option>
                        </select>
                    </div>

                    <div class="mb-4 p-3 bg-light rounded">
                        <small class="text-muted">
                            <strong>Creada:</strong> {{ $task->created_at->format('d/m/Y H:i') }}<br>
                            <strong>Ultima actualizacion:</strong> {{ $task->updated_at->format('d/m/Y H:i') }}
                        </small>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary">
                            Cancelar
                        </a>
                        <button type="submit" class="btn btn-dark">
                            Actualizar
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card mt-3 border-danger">
            <div class="card-body">
                <h6 class="text-danger">Eliminar tarea</h6>
                <p class="text-muted small mb-2">Esta accion no se puede deshacer.</p>
                <form action="{{ route('tasks.destroy', $task) }}" method="POST"
                      onsubmit="return confirm('Seguro que quieres eliminar esta tarea?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger btn-sm">
                        Eliminar
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
