@extends('layouts.app')

@section('titulo', 'Crear Nueva Tarea')

@section('contenido')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">Nueva Tarea</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('tasks.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="titulo" class="form-label">
                            Titulo <span class="text-danger">*</span>
                        </label>
                        <input
                            type="text"
                            class="form-control @error('titulo') is-invalid @enderror"
                            id="titulo"
                            name="titulo"
                            value="{{ old('titulo') }}"
                            placeholder="Ej: Estudiar para el examen"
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
                            placeholder="Detalles de la tarea..."
                        >{{ old('descripcion') }}</textarea>
                        @error('descripcion')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary">
                            Cancelar
                        </a>
                        <button type="submit" class="btn btn-dark">
                            Guardar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
