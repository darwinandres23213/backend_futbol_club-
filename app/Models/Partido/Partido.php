<?php

namespace App\Models\Partido;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Torneo\Torneo;
use App\Models\Partido\EstadisticaPartido;

class Partido extends Model
{
    use HasFactory;

    protected $table = 'partidos';

    protected $fillable = [
        'torneo_id',
        'fecha',
        'lugar',
        'goles_totales',
        'hora_inicio',
        'hora_fin',
    ];

    protected $casts = [
        'fecha' => 'date',
    ];

    // Relaciones
    public function torneo(): BelongsTo
    {
        return $this->belongsTo(Torneo::class, 'torneo_id');
    }

    public function detallePartidos(): HasMany
    {
        return $this->hasMany(DetallePartido::class, 'partido_id');
    }

    public function alineaciones(): HasMany
    {
        return $this->hasMany(Alineacion::class, 'partido_id');
    }

    public function estadisticasPartido(): HasMany
    {
        return $this->hasMany(EstadisticaPartido::class, 'partido_id');
    }
}

