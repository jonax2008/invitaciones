@extends('layouts.app')

@section('title', 'Invitaciones - ' . $evento->nombre)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Invitaciones - {{ $evento->nombre }}</h1>
    <a href="{{ route('eventos.invitaciones.create', $evento) }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-2"></i>Nueva Invitación
    </a>
</div>

<div class="mb-3">
    <a href="{{ route('eventos.show', $evento) }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-2"></i>Volver al Evento
    </a>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card">
    <div class="card-body">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Invitado</th>
                    <th>Cumpleañero</th>
                    <th>Estado</th>
                    <th>Fecha Confirmación</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($invitaciones as $invitacion)
                <tr>
                    <td>{{ $invitacion->invitado->nombre }}</td>
                    <td>{{ $invitacion->nombre_cumpleanero }}</td>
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
                        <a href="{{ route('eventos.invitaciones.edit', [$evento, $invitacion]) }}" class="btn btn-sm btn-warning">
                            <i class="bi bi-pencil"></i>
                        </a>
                        @if($invitacion->estado === 'pendiente')
                        <form action="{{ route('eventos.invitaciones.confirmar', [$evento, $invitacion]) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-success" title="Confirmar">
                                <i class="bi bi-check-circle"></i>
                            </button>
                        </form>
                        @endif
                        <form action="{{ route('eventos.invitaciones.destroy', [$evento, $invitacion]) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar invitación?')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        {{ $invitaciones->links() }}
    </div>
</div>
@endsection