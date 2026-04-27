<?php

namespace App\Http\Controllers;

use App\Models\Evento;
use App\Models\Invitado;
use Illuminate\Http\Request;

class InvitadoController extends Controller
{
    public function index(Evento $evento)
    {
        $invitados = $evento->invitados()->paginate(10);
        return view('invitados.index', compact('evento', 'invitados'));
    }

    public function create(Evento $evento)
    {
        return view('invitados.create', compact('evento'));
    }

    public function store(Request $request, Evento $evento)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'cantidad_adultos' => 'required|integer|min:1',
            'cantidad_ninos' => 'required|integer|min:0',
        ]);

        $evento->invitados()->create($validated);

        return redirect()->route('eventos.invitados.index', $evento)
            ->with('success', 'Invitado creado exitosamente.');
    }

    public function show(Evento $evento, Invitado $invitado)
    {
        $invitado->load('invitaciones');
        return view('invitados.show', compact('evento', 'invitado'));
    }

    public function edit(Evento $evento, Invitado $invitado)
    {
        return view('invitados.edit', compact('evento', 'invitado'));
    }

    public function update(Request $request, Evento $evento, Invitado $invitado)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'cantidad_adultos' => 'required|integer|min:1',
            'cantidad_ninos' => 'required|integer|min:0',
        ]);

        $invitado->update($validated);

        return redirect()->route('eventos.invitados.show', [$evento, $invitado])
            ->with('success', 'Invitado actualizado exitosamente.');
    }

    public function destroy(Evento $evento, Invitado $invitado)
    {
        $invitado->delete();

        return redirect()->route('eventos.invitados.index', $evento)
            ->with('success', 'Invitado eliminado exitosamente.');
    }
}
