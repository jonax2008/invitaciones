@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<h1 class="mb-4">Dashboard</h1>

<div class="row">
    <div class="col-md-4 mb-3">
        <div class="card border-primary">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-calendar-event text-primary"></i> Eventos</h5>
                <p class="card-text display-4">{{ \App\Models\Evento::count() }}</p>
                <a href="{{ route('eventos.index') }}" class="btn btn-primary">Ver Eventos</a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card border-success">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-people text-success"></i> Invitados</h5>
                <p class="card-text display-4">{{ \App\Models\Invitado::count() }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card border-warning">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-envelope text-warning"></i> Invitaciones</h5>
                <p class="card-text display-4">{{ \App\Models\Invitacion::count() }}</p>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Próximos Eventos</div>
            <div class="card-body">
                @php
                $proximosEventos = \App\Models\Evento::where('fecha', '>=', now())->orderBy('fecha')->take(5)->get();
                @endphp
                @if($proximosEventos->count() > 0)
                <ul class="list-group list-group-flush">
                    @foreach($proximosEventos as $evento)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        {{ $evento->nombre }}
                        <span class="badge bg-primary rounded-pill">{{ $evento->fecha->format('d/m/Y') }}</span>
                    </li>
                    @endforeach
                </ul>
                @else
                <p class="text-muted">No hay eventos próximos</p>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Invitaciones Pendientes</div>
            <div class="card-body">
                @php
                $pendientes = \App\Models\Invitacion::where('estado', 'pendiente')->count();
                @endphp
                <p class="display-4">{{ $pendientes }}</p>
                <p class="text-muted">invitaciones esperando confirmación</p>
            </div>
        </div>
    </div>
</div>
@endsection