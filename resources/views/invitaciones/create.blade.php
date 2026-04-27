@extends('layouts.app')

@section('title', 'Nueva Invitación')

@section('content')
<h1 class="mb-4">Nueva Invitación - {{ $evento->nombre }}</h1>

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('eventos.invitaciones.store', $evento) }}">
            @csrf
            <div class="mb-3">
                <label for="invitado_id" class="form-label">Invitado</label>
                <select class="form-select @error('invitado_id') is-invalid @enderror"
                    id="invitado_id" name="invitado_id" required>
                    <option value="">Seleccionar invitado</option>
                    @foreach($invitados as $invitado)
                    <option value="{{ $invitado->id }}" {{ old('invitado_id') == $invitado->id ? 'selected' : '' }}>
                        {{ $invitado->nombre }} ({{ $invitado->cantidad_total }} personas)
                    </option>
                    @endforeach
                </select>
                @error('invitado_id')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="nombre_cumpleanero" class="form-label">Nombre del Cumpleañero</label>
                <input type="text" class="form-control @error('nombre_cumpleanero') is-invalid @enderror"
                    id="nombre_cumpleanero" name="nombre_cumpleanero" value="{{ old('nombre_cumpleanero') }}" required>
                @error('nombre_cumpleanero')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="texto_portada" class="form-label">Texto de Portada</label>
                <textarea class="form-control @error('texto_portada') is-invalid @enderror"
                    id="texto_portada" name="texto_portada" rows="2" required>{{ old('texto_portada') }}</textarea>
                @error('texto_portada')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="mensaje_invitados" class="form-label">Mensaje a Invitados</label>
                <textarea class="form-control @error('mensaje_invitados') is-invalid @enderror"
                    id="mensaje_invitados" name="mensaje_invitados" rows="4" required>{{ old('mensaje_invitados') }}</textarea>
                @error('mensaje_invitados')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="url_foto_cumpleanero" class="form-label">URL de Foto (Google Drive)</label>
                <input type="url" class="form-control @error('url_foto_cumpleanero') is-invalid @enderror"
                    id="url_foto_cumpleanero" name="url_foto_cumpleanero" value="{{ old('url_foto_cumpleanero') }}" placeholder="https://drive.google.com/...">
                @error('url_foto_cumpleanero')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary">Crear Invitación</button>
            <a href="{{ route('eventos.invitaciones.index', $evento) }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
@endsection