<?php

namespace App\Models\Partido;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Equipo\Equipo;

class DetallePartido extends Model
{
    use HasFactory;

    protected $table = 'detalle_partidos';

    protected $fillable = [
        'partido_id',
        'equipo_id',
        'visitante',
        'goles_local',
        'goles_visitante',
    ];

    protected $casts = [
        'visitante' => 'boolean',
    ];

    // Relaciones
    public function partido(): BelongsTo
    {
        return $this->belongsTo(Partido::class, 'partido_id');
    }

    public function equipo(): BelongsTo
    {
        return $this->belongsTo(Equipo::class, 'equipo_id');
    }
}

