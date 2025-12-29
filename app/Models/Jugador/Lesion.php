<?php

namespace App\Models\Jugador;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Lesion extends Model
{
    use HasFactory;

    protected $table = 'lesiones';

    protected $fillable = [
        'jugador_id',
        'fecha_inicio',
        'fecha_fin',
        'gravedad',
        'estado',
    ];

    protected $casts = [
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date',
    ];

    // Relaciones
    public function jugador(): BelongsTo
    {
        return $this->belongsTo(Jugador::class, 'jugador_id');
    }
}

