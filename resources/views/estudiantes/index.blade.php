@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Lista de Estudiantes</h1>

    {{-- Mensaje de éxito --}}
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Botón para ir al formulario de creación --}}
    <a href="{{ route('estudiantes.create') }}" class="btn btn-primary mb-3">
        Nuevo Estudiante
    </a>

    {{-- Tabla de estudiantes --}}
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombres</th>
                <th>Apellidos</th>
                <th>CI</th>
                <th>Edad</th>
                <th>Fecha de Nacimiento</th>
                <th>Email</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($estudiantes as $estudiante)
                <tr>
                    <td>{{ $estudiante->id }}</td>
                    <td>{{ $estudiante->nombres }}</td>
                    <td>{{ $estudiante->apellidos }}</td>
                    <td>{{ $estudiante->ci }}</td>
                    <td>{{ $estudiante->edad }}</td>
                    <td>{{ \Carbon\Carbon::parse($estudiante->fecha_nacimiento)->format('d/m/Y') }}</td>
                    <td>{{ $estudiante->email }}</td>
                    <td>
                        @if($estudiante->estado)
                            <span class="badge bg-success">Activo</span>
                        @else
                            <span class="badge bg-danger">Inactivo</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">No hay estudiantes registrados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
