@extends('layouts.app')

@section('title', $invitado->nombre)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>{{ $invitado->nombre }}</h1>
    <div>
        <a href="{{ route('eventos.invitados.edit', [$evento, $invitado]) }}" class="btn btn-warning">
            <i class="bi bi-pencil me-2"></i>Editar
        </a>
        <a href="{{ route('eventos.invitados.index', $evento) }}" class="btn btn-secondary">Volver</a>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Detalles del Invitado</div>
            <div class="card-body">
                <p><strong>Adultos:</strong> {{ $invitado->cantidad_adultos }}</p>
                <p><strong>Niños:</strong> {{ $invitado->cantidad_ninos }}</p>
                <p><strong>Total:</strong> {{ $invitado->cantidad_total }}</p>
                <p><strong>Evento:</strong> {{ $evento->nombre }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Invitaciones</div>
            <div class="card-body">
                @forelse($invitado->invitaciones as $invitacion)
                <div class="border-bottom py-2">
                    <strong>{{ $invitacion->nombre_cumpleanero }}</strong>
                    <span class="badge bg-{{ $invitacion->estado === 'confirmada' ? 'success' : 'warning' }}">
                        {{ ucfirst($invitacion->estado) }}
                    </span>
                </div>
                @empty
                <p class="text-muted">No hay invitaciones</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

<form action="{{ route('eventos.invitados.destroy', [$evento, $invitado]) }}" method="POST" class="mt-4">
    @csrf @method('DELETE')
    <button type="submit" class="btn btn-danger" onclick="return confirm('¿Eliminar invitado?')">
        <i class="bi bi-trash me-2"></i>Eliminar Invitado
    </button>
</form>
@endsection