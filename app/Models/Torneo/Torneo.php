<?php

namespace App\Models\Torneo;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Partido\Partido;

class Torneo extends Model
{
    use HasFactory;

    protected $table = 'torneos';

    protected $fillable = [
        'nombre',
        'temporada',
    ];

    // Relaciones
    public function partidos(): HasMany
    {
        return $this->hasMany(Partido::class, 'torneo_id');
    }

    public function inscripciones(): HasMany
    {
        return $this->hasMany(\App\Models\Torneo\InscripcionTorneo::class, 'torneo_id');
    }
}

