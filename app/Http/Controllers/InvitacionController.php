<?php

namespace App\Http\Controllers;

use App\Models\Evento;
use App\Models\Invitacion;
use App\Models\Invitado;
use Illuminate\Http\Request;

class InvitacionController extends Controller
{
    public function index(Evento $evento)
    {
        $invitaciones = $evento->invitaciones()->with('invitado')->paginate(10);
        return view('invitaciones.index', compact('evento', 'invitaciones'));
    }

    public function create(Evento $evento)
    {
        $invitados = $evento->invitados;
        return view('invitaciones.create', compact('evento', 'invitados'));
    }

    public function store(Request $request, Evento $evento)
    {
        $validated = $request->validate([
            'invitado_id' => 'required|exists:invitados,id',
            'texto_portada' => 'required|string|max:500',
            'mensaje_invitados' => 'required|string',
            'nombre_cumpleanero' => 'required|string|max:255',
            'url_foto_cumpleanero' => 'nullable|url',
        ]);

        $evento->invitaciones()->create($validated);

        return redirect()->route('eventos.invitaciones.index', $evento)
            ->with('success', 'Invitación creada exitosamente.');
    }

    public function show(Evento $evento, Invitacion $invitacion)
    {
        $invitacion->load('invitado');
        return view('invitaciones.show', compact('evento', 'invitacion'));
    }

    public function edit(Evento $evento, Invitacion $invitacion)
    {
        $invitados = $evento->invitados;
        return view('invitaciones.edit', compact('evento', 'invitacion', 'invitados'));
    }

    public function update(Request $request, Evento $evento, Invitacion $invitacion)
    {
        $validated = $request->validate([
            'invitado_id' => 'required|exists:invitados,id',
            'texto_portada' => 'required|string|max:500',
            'mensaje_invitados' => 'required|string',
            'nombre_cumpleanero' => 'required|string|max:255',
            'url_foto_cumpleanero' => 'nullable|url',
        ]);

        $invitacion->update($validated);

        return redirect()->route('eventos.invitaciones.show', [$evento, $invitacion])
            ->with('success', 'Invitación actualizada exitosamente.');
    }

    public function destroy(Evento $evento, Invitacion $invitacion)
    {
        $invitacion->delete();

        return redirect()->route('eventos.invitaciones.index', $evento)
            ->with('success', 'Invitación eliminada exitosamente.');
    }

    public function confirmar(Evento $evento, Invitacion $invitacion)
    {
        $invitacion->confirmar();

        return redirect()->back()
            ->with('success', 'Invitación confirmada exitosamente.');
    }
}
