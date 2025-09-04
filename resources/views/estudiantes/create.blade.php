@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Registrar Nuevo Estudiante</h1>

    {{-- Errores de validación --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>¡Error!</strong> Revisa los siguientes campos:<br><br>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Formulario --}}
    <form action="{{ route('estudiantes.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Nombres:</label>
            <input type="text" name="nombres" value="{{ old('nombres') }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Apellidos:</label>
            <input type="text" name="apellidos" value="{{ old('apellidos') }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">CI:</label>
            <input type="number" name="ci" value="{{ old('ci') }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Edad:</label>
            <input type="number" name="edad" value="{{ old('edad') }}" class="form-control" min="1" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Fecha de Nacimiento:</label>
            <input type="date" name="fecha_nacimiento" value="{{ old('fecha_nacimiento') }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Correo electrónico:</label>
            <input type="email" name="email" value="{{ old('email') }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Estado:</label>
            <select name="estado" class="form-control" required>
                <option value="1" {{ old('estado') == '1' ? 'selected' : '' }}>Activo</option>
                <option value="0" {{ old('estado') == '0' ? 'selected' : '' }}>Inactivo</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success">Guardar</button>
        <a href="{{ route('estudiantes.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection
