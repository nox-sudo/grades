@extends('layouts.app')
@section('title', 'Editar Materia')
@section('content')
<h2>Editar Materia</h2>
<form action="{{ route('subjects.update', $subject) }}" method="POST" style="max-width:500px;">
    @csrf @method('PUT')
    <div class="form-group">
        <label>Nombre de la materia *</label>
        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
               value="{{ old('name', $subject->name) }}" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="form-group">
        <label>Docente</label>
        <input type="text" name="teacher" class="form-control" value="{{ old('teacher', $subject->teacher) }}">
    </div>
    <button type="submit" class="btn btn-success">Actualizar</button>
    <a href="{{ route('subjects.index') }}" class="btn btn-secondary">Cancelar</a>
</form>
@endsection
