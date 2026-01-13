<?php

namespace App\Models\Partido;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Jugador\Jugador;

class EstadisticaPartido extends Model
{
    use HasFactory;

    protected $table = 'estadisticas_partido';

    protected $fillable = [
        'partido_id',
        'jugador_id',
        'goles',
        'asistencias',
        'tarjetas_amarillas',
        'tarjetas_rojas',
    ];

    protected $casts = [
        'goles' => 'integer',
        'asistencias' => 'integer',
        'tarjetas_amarillas' => 'integer',
        'tarjetas_rojas' => 'integer',
    ];

    // Relaciones
    public function partido(): BelongsTo
    {
        return $this->belongsTo(Partido::class, 'partido_id');
    }

    public function jugador(): BelongsTo
    {
        return $this->belongsTo(Jugador::class, 'jugador_id');
    }
}

