<?php

namespace App\Models\Usuario;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Jugador\Jugador;

class Acudiente extends Model
{
    use HasFactory;

    protected $table = 'acudientes';

    protected $fillable = [
        'usuario_id',
        'relacion',
    ];

    // Relaciones
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    public function jugadores(): HasMany
    {
        return $this->hasMany(Jugador::class, 'acudiente_id');
    }
}

