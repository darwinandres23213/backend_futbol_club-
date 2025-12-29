<?php

namespace App\Models\Categoria;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Equipo\Equipo;
use App\Models\Cuota\Cuota;

class Categoria extends Model
{
    use HasFactory;

    protected $table = 'categorias';

    protected $fillable = [
        'nombre',
        'edad_min',
        'edad_max',
    ];

    // Relaciones
    public function equipos(): HasMany
    {
        return $this->hasMany(Equipo::class, 'categoria_id');
    }

    public function cuotas(): HasMany
    {
        return $this->hasMany(Cuota::class, 'categoria_id');
    }
}

