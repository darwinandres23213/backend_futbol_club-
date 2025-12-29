<?php

namespace App\Models\Equipo;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Categoria\Categoria;
use App\Models\Usuario\Entrenador;
use App\Models\Jugador\Jugador;
use App\Models\Partido\DetallePartido;
use App\Models\Torneo\InscripcionTorneo;
use App\Models\Entrenamiento\Entrenamiento;

class Equipo extends Model
{
    use HasFactory;

    protected $table = 'equipos';

    protected $fillable = [
        'nombre',
        'categoria_id',
        'entrenador_id',
    ];

    // Relaciones
    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }

    public function entrenador(): BelongsTo
    {
        return $this->belongsTo(Entrenador::class, 'entrenador_id');
    }

    public function jugadores(): HasMany
    {
        return $this->hasMany(Jugador::class, 'equipo_id');
    }

    public function detallePartidos(): HasMany
    {
        return $this->hasMany(DetallePartido::class, 'equipo_id');
    }

    public function inscripcionesTorneo(): HasMany
    {
        return $this->hasMany(InscripcionTorneo::class, 'equipo_id');
    }

    public function entrenamientos(): HasMany
    {
        return $this->hasMany(Entrenamiento::class, 'equipo_id');
    }
}

