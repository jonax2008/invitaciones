@extends('layouts.app')

@section('title', 'Invitación de ' . $invitacion->nombre_cumpleanero)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Invitación de {{ $invitacion->nombre_cumpleanero }}</h1>
    <div>
        <a href="{{ route('eventos.invitaciones.edit', [$evento, $invitacion]) }}" class="btn btn-warning">
            <i class="bi bi-pencil me-2"></i>Editar
        </a>
        <a href="{{ route('eventos.invitaciones.index', $evento) }}" class="btn btn-secondary">Volver</a>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Detalles de la Invitación</div>
            <div class="card-body">
                <p><strong>Invitado:</strong> {{ $invitacion->invitado->nombre }}</p>
                <p><strong>Cumpleañero:</strong> {{ $invitacion->nombre_cumpleanero }}</p>
                <p><strong>Estado:</strong>
                    <span class="badge bg-{{ $invitacion->estado === 'confirmada' ? 'success' : 'warning' }}">
                        {{ ucfirst($invitacion->estado) }}
                    </span>
                </p>
                <p><strong>Fecha de Confirmación:</strong> {{ $invitacion->fecha_confirmacion ? $invitacion->fecha_confirmacion->format('d/m/Y H:i') : '-' }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Contenido</div>
            <div class="card-body">
                <p><strong>Texto de Portada:</strong></p>
                <p>{{ $invitacion->texto_portada }}</p>
                <p><strong>Mensaje:</strong></p>
                <p>{{ $invitacion->mensaje_invitados }}</p>
                @if($invitacion->url_foto_cumpleanero)
                <p><strong>Foto:</strong> <a href="{{ $invitacion->url_foto_cumpleanero }}" target="_blank">Ver foto</a></p>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="mt-4">
    @if($invitacion->estado === 'pendiente')
    <form action="{{ route('eventos.invitaciones.confirmar', [$evento, $invitacion]) }}" method="POST" class="d-inline">
        @csrf
        <button type="submit" class="btn btn-success">
            <i class="bi bi-check-circle me-2"></i>Confirmar Asistencia
        </button>
    </form>
    @endif
    <form action="{{ route('eventos.invitaciones.destroy', [$evento, $invitacion]) }}" method="POST" class="d-inline">
        @csrf @method('DELETE')
        <button type="submit" class="btn btn-danger" onclick="return confirm('¿Eliminar invitación?')">
            <i class="bi bi-trash me-2"></i>Eliminar Invitación
        </button>
    </form>
</div>
@endsection