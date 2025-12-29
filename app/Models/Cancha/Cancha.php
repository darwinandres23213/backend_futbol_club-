<?php

namespace App\Models\Cancha;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Entrenamiento\Entrenamiento;

class Cancha extends Model
{
    use HasFactory;

    protected $table = 'canchas';

    protected $fillable = [
        'nombre',
        'direccion',
        'tipo',
    ];

    // Relaciones
    public function entrenamientos(): HasMany
    {
        return $this->hasMany(Entrenamiento::class, 'cancha_id');
    }
}

