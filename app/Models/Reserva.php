<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reserva extends Model
{
    // Campos que el cliente puede proporcionar al solicitar una reserva
    protected $fillable = [
        'fecha_hora_inicio',
        'fecha_hora_fin',
    ];

    // Tipos de datos de los campos
    protected function casts(): array
    {
        return [
            'fecha_hora_inicio' => 'datetime',
            'fecha_hora_fin' => 'datetime',
            'precio_por_hora' => 'decimal:2',
            'total' => 'decimal:2',
        ];
    }

    // Relación: una reserva pertenece a un salón
    public function salon(): BelongsTo
    {
        return $this->belongsTo(Salon::class, 'salon_id');
    }

    // Relación: una reserva pertenece a un cliente
    public function cliente(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cliente_id');
    }
}
