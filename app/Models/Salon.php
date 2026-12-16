<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Salon extends Model
{
    protected $fillable = [
        'nombre',
        'descripcion',
        'direccion',
        'capacidad',
        'precio_por_hora',
        'activo',
    ];

    public function anfitrion(): BelongsTo
    {
        return $this->belongsTo(User::class, 'anfitrion_id');
    }

    public function reservas(): HasMany
    {
        return $this->hasMany(Reserva::class, 'salon_id');
    }
}
