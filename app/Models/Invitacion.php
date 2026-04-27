<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Invitacion extends Model
{
    use HasFactory;

    protected $fillable = [
        'evento_id',
        'invitado_id',
        'texto_portada',
        'mensaje_invitados',
        'nombre_cumpleanero',
        'url_foto_cumpleanero',
        'estado',
        'fecha_confirmacion',
    ];

    protected $casts = [
        'fecha_confirmacion' => 'datetime',
    ];

    public function evento(): BelongsTo
    {
        return $this->belongsTo(Evento::class);
    }

    public function invitado(): BelongsTo
    {
        return $this->belongsTo(Invitado::class);
    }

    public function confirmar(): void
    {
        $this->update([
            'estado' => 'confirmada',
            'fecha_confirmacion' => now(),
        ]);
    }
}
