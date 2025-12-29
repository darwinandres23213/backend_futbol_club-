<?php

namespace App\Models\Entrenamiento;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Equipo\Equipo;
use App\Models\Usuario\Entrenador;
use App\Models\Cancha\Cancha;

class Entrenamiento extends Model
{
    use HasFactory;

    protected $table = 'entrenamientos';

    protected $fillable = [
        'fecha',
        'hora_inicio',
        'hora_fin',
        'equipo_id',
        'entrenador_id',
        'cancha_id',
    ];

    protected $casts = [
        'fecha' => 'date',
    ];

    // Relaciones
    public function equipo(): BelongsTo
    {
        return $this->belongsTo(Equipo::class, 'equipo_id');
    }

    public function entrenador(): BelongsTo
    {
        return $this->belongsTo(Entrenador::class, 'entrenador_id');
    }

    public function cancha(): BelongsTo
    {
        return $this->belongsTo(Cancha::class, 'cancha_id');
    }
}

