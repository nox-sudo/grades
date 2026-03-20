@extends('layouts.app')
@section('title', $subject->name)
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h2>{{ $subject->name }}</h2>
        @if($subject->teacher)
            <p class="text-muted mb-0">Docente: {{ $subject->teacher }}</p>
        @endif
    </div>
    <div>
        <a href="{{ route('grades.create', $subject) }}" class="btn btn-success">+ Agregar Actividad</a>
        <a href="{{ route('subjects.index') }}" class="btn btn-secondary ml-2">← Volver</a>
    </div>
</div>

@if($average !== null)
<div class="alert alert-info">
    <strong>Promedio general:</strong> {{ number_format($average, 2) }} / 100
</div>
@endif

<table class="table table-bordered table-hover">
    <thead class="thead-dark">
        <tr>
            <th>Fecha</th>
            <th>Tipo</th>
            <th>Descripción</th>
            <th>Calificación</th>
            <th>Notas</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @forelse($grades as $grade)
        <tr>
            <td>{{ $grade->date->format('d/m/Y') }}</td>
            <td><span class="badge badge-secondary">{{ ucfirst($grade->activity_type) }}</span></td>
            <td>{{ $grade->description }}</td>
            <td>
                <strong class="{{ $grade->grade >= 60 ? 'text-success' : 'text-danger' }}">
                    {{ $grade->grade }}
                </strong>
            </td>
            <td>{{ $grade->notes ?? '—' }}</td>
            <td>
                <a href="{{ route('grades.edit', [$subject, $grade]) }}" class="btn btn-warning btn-sm">Editar</a>
                <form action="{{ route('grades.destroy', [$subject, $grade]) }}" method="POST" style="display:inline;"
                      onsubmit="return confirm('¿Eliminar esta calificación?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm">Eliminar</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="6" class="text-center text-muted">No hay calificaciones registradas para esta materia.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
