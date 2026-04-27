<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Invitado extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'cantidad_adultos',
        'cantidad_ninos',
        'evento_id',
    ];

    protected $casts = [
        'cantidad_adultos' => 'integer',
        'cantidad_ninos' => 'integer',
    ];

    public function evento(): BelongsTo
    {
        return $this->belongsTo(Evento::class);
    }

    public function invitaciones(): HasMany
    {
        return $this->hasMany(Invitacion::class);
    }

    public function getCantidadTotalAttribute(): int
    {
        return $this->cantidad_adultos + $this->cantidad_ninos;
    }
}
