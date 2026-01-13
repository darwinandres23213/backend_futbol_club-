<?php

namespace App\Models\Jugador;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Usuario\Usuario;
use App\Models\Equipo\Equipo;
use App\Models\Usuario\Acudiente;
use App\Models\Pago\PagoJugador;
use App\Models\Partido\Alineacion;
use App\Models\Partido\EstadisticaPartido;

class Jugador extends Model
{
    use HasFactory;

    protected $table = 'jugadores';

    protected $fillable = [
        'fecha_nacimiento',
        'edad',
        'posicion',
        'estado',
        'usuario_id',
        'equipo_id',
        'acudiente_id',
    ];

    protected $casts = [
        'fecha_nacimiento' => 'date',
    ];

    // Relaciones
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    public function equipo(): BelongsTo
    {
        return $this->belongsTo(Equipo::class, 'equipo_id');
    }

    public function acudiente(): BelongsTo
    {
        return $this->belongsTo(Acudiente::class, 'acudiente_id');
    }

    public function asistencias(): HasMany
    {
        return $this->hasMany(Asistencia::class, 'jugador_id');
    }

    public function pagosJugador(): HasMany
    {
        return $this->hasMany(PagoJugador::class, 'jugador_id');
    }

    public function lesiones(): HasMany
    {
        return $this->hasMany(Lesion::class, 'jugador_id');
    }

    public function alineaciones(): HasMany
    {
        return $this->hasMany(Alineacion::class, 'jugador_id');
    }

    public function estadisticasPartido(): HasMany
    {
        return $this->hasMany(EstadisticaPartido::class, 'jugador_id');
    }
}

