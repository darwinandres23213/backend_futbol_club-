<?php

namespace App\Models\Cuota;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Categoria\Categoria;
use App\Models\Pago\PagoJugador;

class Cuota extends Model
{
    use HasFactory;

    protected $table = 'cuotas';

    protected $fillable = [
        'categoria_id',
        'valor_mensual',
        'fecha_inicio',
        'fecha_fin',
    ];

    protected $casts = [
        'valor_mensual' => 'decimal:2',
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date',
    ];

    // Relaciones
    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }

    public function pagosJugador(): HasMany
    {
        return $this->hasMany(PagoJugador::class, 'cuota_id');
    }
}

