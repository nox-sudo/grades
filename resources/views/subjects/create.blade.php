@extends('layouts.app')
@section('title', 'Nueva Materia')
@section('content')
<h2>Nueva Materia</h2>
<form action="{{ route('subjects.store') }}" method="POST" style="max-width:500px;">
    @csrf
    <div class="form-group">
        <label>Nombre de la materia *</label>
        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
               value="{{ old('name') }}" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="form-group">
        <label>Docente</label>
        <input type="text" name="teacher" class="form-control" value="{{ old('teacher') }}">
    </div>
    <button type="submit" class="btn btn-success">Guardar</button>
    <a href="{{ route('subjects.index') }}" class="btn btn-secondary">Cancelar</a>
</form>
@endsection
