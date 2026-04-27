@extends('layouts.app')

@section('title', $user->name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>{{ $user->name }}</h1>
    <div>
        <a href="{{ route('users.edit', $user) }}" class="btn btn-warning">
            <i class="bi bi-pencil me-2"></i>Editar
        </a>
        <a href="{{ route('users.index') }}" class="btn btn-secondary">Volver</a>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Detalles del Usuario</div>
            <div class="card-body">
                <p><strong>Nombre:</strong> {{ $user->name }}</p>
                <p><strong>Correo:</strong> {{ $user->email }}</p>
                <p><strong>Rol:</strong>
                    <span class="badge bg-{{ $user->rol === 'administrador' ? 'danger' : 'info' }}">
                        {{ $user->rol === 'administrador' ? 'Administrador' : 'Administrador de Evento' }}
                    </span>
                </p>
                <p><strong>Evento:</strong> {{ $user->evento?->nombre ?? 'Sin asignar' }}</p>
                <p><strong>Creado:</strong> {{ $user->created_at->format('d/m/Y H:i') }}</p>
            </div>
        </div>
    </div>
</div>

<form action="{{ route('users.destroy', $user) }}" method="POST" class="mt-4">
    @csrf @method('DELETE')
    <button type="submit" class="btn btn-danger" onclick="return confirm('¿Eliminar usuario?')">
        <i class="bi bi-trash me-2"></i>Eliminar Usuario
    </button>
</form>
@endsection