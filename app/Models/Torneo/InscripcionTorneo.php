<?php

namespace App\Models\Torneo;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Equipo\Equipo;

class InscripcionTorneo extends Model
{
    use HasFactory;

    protected $table = 'inscripciones_torneo';

    protected $fillable = [
        'torneo_id',
        'equipo_id',
        'estado',
        'posicion_final',
    ];

    // Relaciones
    public function torneo(): BelongsTo
    {
        return $this->belongsTo(Torneo::class, 'torneo_id');
    }

    public function equipo(): BelongsTo
    {
        return $this->belongsTo(Equipo::class, 'equipo_id');
    }
}

