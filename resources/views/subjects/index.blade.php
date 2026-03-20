@extends('layouts.app')
@section('title', 'Mis Materias')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Mis Materias</h2>
    <a href="{{ route('subjects.create') }}" class="btn btn-primary">+ Nueva Materia</a>
</div>
<table class="table table-bordered table-hover">
    <thead class="thead-dark">
        <tr>
            <th>#</th>
            <th>Materia</th>
            <th>Docente</th>
            <th>Actividades</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @forelse($subjects as $subject)
        <tr>
            <td>{{ $subject->id }}</td>
            <td>{{ $subject->name }}</td>
            <td>{{ $subject->teacher ?? '—' }}</td>
            <td>{{ $subject->grades_count }}</td>
            <td>
                <a href="{{ route('subjects.show', $subject) }}" class="btn btn-info btn-sm">Ver calificaciones</a>
                <a href="{{ route('subjects.edit', $subject) }}" class="btn btn-warning btn-sm">Editar</a>
                <form action="{{ route('subjects.destroy', $subject) }}" method="POST" style="display:inline;"
                      onsubmit="return confirm('¿Eliminar esta materia?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm">Eliminar</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="5" class="text-center text-muted">No hay materias registradas.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
