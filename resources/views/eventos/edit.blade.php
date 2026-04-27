@extends('layouts.app')

@section('title', 'Editar Evento')

@section('content')
<h1 class="mb-4">Editar Evento</h1>

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('eventos.update', $evento) }}">
            @csrf @method('PUT')
            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre</label>
                <input type="text" class="form-control @error('nombre') is-invalid @enderror"
                    id="nombre" name="nombre" value="{{ old('nombre', $evento->nombre) }}" required>
                @error('nombre')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="fecha" class="form-label">Fecha</label>
                    <input type="date" class="form-control @error('fecha') is-invalid @enderror"
                        id="fecha" name="fecha" value="{{ old('fecha', $evento->fecha) }}" required>
                    @error('fecha')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="hora" class="form-label">Hora</label>
                    <input type="time" class="form-control @error('hora') is-invalid @enderror"
                        id="hora" name="hora" value="{{ old('hora', $evento->hora) }}" required>
                    @error('hora')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="mb-3">
                <label for="link_maps" class="form-label">Link de Google Maps</label>
                <input type="url" class="form-control @error('link_maps') is-invalid @enderror"
                    id="link_maps" name="link_maps" value="{{ old('link_maps', $evento->link_maps) }}">
                @error('link_maps')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary">Actualizar Evento</button>
            <a href="{{ route('eventos.show', $evento) }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
@endsection