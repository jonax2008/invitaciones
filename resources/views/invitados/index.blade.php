@extends('layouts.app')

@section('title', 'Invitados - ' . $evento->nombre)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Invitados - {{ $evento->nombre }}</h1>
    <a href="{{ route('eventos.invitados.create', $evento) }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-2"></i>Nuevo Invitado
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
                    <th>Nombre</th>
                    <th>Adultos</th>
                    <th>Niños</th>
                    <th>Total</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($invitados as $invitado)
                <tr>
                    <td>{{ $invitado->nombre }}</td>
                    <td>{{ $invitado->cantidad_adultos }}</td>
                    <td>{{ $invitado->cantidad_ninos }}</td>
                    <td>{{ $invitado->cantidad_total }}</td>
                    <td>
                        <a href="{{ route('eventos.invitados.show', [$evento, $invitado]) }}" class="btn btn-sm btn-info">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="{{ route('eventos.invitados.edit', [$evento, $invitado]) }}" class="btn btn-sm btn-warning">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('eventos.invitados.destroy', [$evento, $invitado]) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar invitado?')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        {{ $invitados->links() }}
    </div>
</div>
@endsection