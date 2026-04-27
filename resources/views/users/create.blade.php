@extends('layouts.app')

@section('title', 'Nuevo Usuario')

@section('content')
<h1 class="mb-4">Nuevo Usuario</h1>

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('users.store') }}">
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label">Nombre</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror"
                    id="name" name="name" value="{{ old('name') }}" required>
                @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Correo Electrónico</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror"
                    id="email" name="email" value="{{ old('email') }}" required>
                @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Contraseña</label>
                <input type="password" class="form-control @error('password') is-invalid @enderror"
                    id="password" name="password" required>
                @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Confirmar Contraseña</label>
                <input type="password" class="form-control"
                    id="password_confirmation" name="password_confirmation" required>
            </div>
            <div class="mb-3">
                <label for="rol" class="form-label">Rol</label>
                <select class="form-select @error('rol') is-invalid @enderror"
                    id="rol" name="rol" required>
                    <option value="">Seleccionar rol</option>
                    <option value="administrador" {{ old('rol') == 'administrador' ? 'selected' : '' }}>Administrador</option>
                    <option value="administrador_evento" {{ old('rol') == 'administrador_evento' ? 'selected' : '' }}>Administrador de Evento</option>
                </select>
                @error('rol')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3" id="evento-field" style="display: none;">
                <label for="evento_id" class="form-label">Evento</label>
                <select class="form-select @error('evento_id') is-invalid @enderror"
                    id="evento_id" name="evento_id">
                    <option value="">Seleccionar evento</option>
                    @foreach($eventos as $evento)
                    <option value="{{ $evento->id }}" {{ old('evento_id') == $evento->id ? 'selected' : '' }}>
                        {{ $evento->nombre }}
                    </option>
                    @endforeach
                </select>
                @error('evento_id')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary">Crear Usuario</button>
            <a href="{{ route('users.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>

@push('scripts')
<script>
    document.getElementById('rol').addEventListener('change', function() {
        const eventoField = document.getElementById('evento-field');
        eventoField.style.display = this.value === 'administrador_evento' ? 'block' : 'none';
    });
</script>
@endpush
@endsection