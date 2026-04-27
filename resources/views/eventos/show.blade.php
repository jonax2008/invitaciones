@extends('layouts.app')

@section('title', $evento->nombre)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>{{ $evento->nombre }}</h1>
    <div>
        <a href="{{ route('eventos.edit', $evento) }}" class="btn btn-warning">
            <i class="bi bi-pencil me-2"></i>Editar
        </a>
        <a href="{{ route('eventos.index') }}" class="btn btn-secondary">Volver</a>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Detalles del Evento</div>
            <div class="card-body">
                <p><strong>Fecha:</strong> {{ $evento->fecha->format('d/m/Y') }}</p>
                <p><strong>Hora:</strong> {{ $evento->hora }}</p>
                @if($evento->link_maps)
                <p><strong>Ubicación:</strong> <a href="{{ $evento->link_maps }}" target="_blank">Ver en Maps</a></p>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Invitados</span>
                <a href="{{ route('eventos.invitados.create', $evento) }}" class="btn btn-sm btn-primary">
                    <i class="bi bi-plus-circle"></i> Agregar
                </a>
            </div>
            <div class="card-body">
                <p class="display-4 text-center">{{ $evento->invitados->count() }}</p>
                <p class="text-muted text-center">invitados registrados</p>
            </div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Invitaciones</span>
        <a href="{{ route('eventos.invitaciones.create', $evento) }}" class="btn btn-sm btn-primary">
            <i class="bi bi-plus-circle"></i> Crear Invitación
        </a>
    </div>
    <div class="card-body">
        <table class="table table-sm">
            <thead>
                <tr>
                    <th>Invitado</th>
                    <th>Estado</th>
                    <th>Fecha Confirmación</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($evento->invitaciones as $invitacion)
                <tr>
                    <td>{{ $invitacion->invitado->nombre }}</td>
                    <td>
                        <span class="badge bg-{{ $invitacion->estado === 'confirmada' ? 'success' : 'warning' }}">
                            {{ ucfirst($invitacion->estado) }}
                        </span>
                    </td>
                    <td>{{ $invitacion->fecha_confirmacion ? $invitacion->fecha_confirmacion->format('d/m/Y H:i') : '-' }}</td>
                    <td>
                        <a href="{{ route('eventos.invitaciones.show', [$evento, $invitacion]) }}" class="btn btn-sm btn-info">
                            <i class="bi bi-eye"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center">No hay invitaciones</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <div class="card-header">Lista de Invitados</div>
    <div class="card-body">
        <table class="table table-sm">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Adultos</th>
                    <th>Niños</th>
                    <th>Total</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($evento->invitados as $invitado)
                <tr>
                    <td>{{ $invitado->nombre }}</td>
                    <td>{{ $invitado->cantidad_adultos }}</td>
                    <td>{{ $invitado->cantidad_ninos }}</td>
                    <td>{{ $invitado->cantidad_total }}</td>
                    <td>
                        <a href="{{ route('eventos.invitados.show', [$evento, $invitado]) }}" class="btn btn-sm btn-info">
                            <i class="bi bi-eye"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center">No hay invitados</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection