<?php

namespace App\Models\Pago;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Jugador\Jugador;
use App\Models\Cuota\Cuota;

class PagoJugador extends Model
{
    use HasFactory;

    protected $table = 'pagos_jugador';

    protected $fillable = [
        'jugador_id',
        'cuota_id',
        'mes',
        'anio',
        'valor_pagado',
        'estado',
        'fecha_pago',
    ];

    protected $casts = [
        'valor_pagado' => 'decimal:2',
        'fecha_pago' => 'date',
    ];

    // Relaciones
    public function jugador(): BelongsTo
    {
        return $this->belongsTo(Jugador::class, 'jugador_id');
    }

    public function cuota(): BelongsTo
    {
        return $this->belongsTo(Cuota::class, 'cuota_id');
    }
}

