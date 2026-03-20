@extends('layouts.app')
@section('title', 'Editar Actividad')
@section('content')
<h2>Editar Actividad — {{ $subject->name }}</h2>
<form action="{{ route('grades.update', [$subject, $grade]) }}" method="POST" style="max-width:500px;">
    @csrf @method('PUT')
    <div class="form-group">
        <label>Tipo de actividad *</label>
        <select name="activity_type" class="form-control @error('activity_type') is-invalid @enderror" required>
            @foreach(['tarea','actividad','quiz','parcial','otro'] as $type)
                <option value="{{ $type }}" {{ old('activity_type', $grade->activity_type) == $type ? 'selected' : '' }}>
                    {{ ucfirst($type) }}
                </option>
            @endforeach
        </select>
        @error('activity_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="form-group">
        <label>Descripción *</label>
        <input type="text" name="description" class="form-control @error('description') is-invalid @enderror"
               value="{{ old('description', $grade->description) }}" required>
        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="form-group">
        <label>Calificación (0–100) *</label>
        <input type="number" name="grade" step="0.01" min="0" max="100"
               class="form-control @error('grade') is-invalid @enderror"
               value="{{ old('grade', $grade->grade) }}" required>
        @error('grade')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="form-group">
        <label>Fecha *</label>
        <input type="date" name="date" class="form-control @error('date') is-invalid @enderror"
               value="{{ old('date', $grade->date->format('Y-m-d')) }}" required>
        @error('date')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="form-group">
        <label>Notas (opcional)</label>
        <textarea name="notes" class="form-control" rows="3">{{ old('notes', $grade->notes) }}</textarea>
    </div>
    <button type="submit" class="btn btn-success">Actualizar</button>
    <a href="{{ route('subjects.show', $subject) }}" class="btn btn-secondary">Cancelar</a>
</form>
@endsection
