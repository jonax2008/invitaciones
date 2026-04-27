@extends('layouts.app')

@section('title', 'Nuevo Invitado')

@section('content')
<h1 class="mb-4">Nuevo Invitado - {{ $evento->nombre }}</h1>

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('eventos.invitados.store', $evento) }}">
            @csrf
            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre</label>
                <input type="text" class="form-control @error('nombre') is-invalid @enderror"
                    id="nombre" name="nombre" value="{{ old('nombre') }}" required>
                @error('nombre')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="cantidad_adultos" class="form-label">Cantidad de Adultos</label>
                    <input type="number" class="form-control @error('cantidad_adultos') is-invalid @enderror"
                        id="cantidad_adultos" name="cantidad_adultos" value="{{ old('cantidad_adultos', 1) }}" min="1" required>
                    @error('cantidad_adultos')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="cantidad_ninos" class="form-label">Cantidad de Niños</label>
                    <input type="number" class="form-control @error('cantidad_ninos') is-invalid @enderror"
                        id="cantidad_ninos" name="cantidad_ninos" value="{{ old('cantidad_ninos', 0) }}" min="0" required>
                    @error('cantidad_ninos')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Crear Invitado</button>
            <a href="{{ route('eventos.invitados.index', $evento) }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
@endsection