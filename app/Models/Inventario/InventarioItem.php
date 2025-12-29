<?php

namespace App\Models\Inventario;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InventarioItem extends Model
{
    use HasFactory;

    protected $table = 'inventario_items';

    protected $fillable = [
        'nombre',
        'categoria_inventario_id',
        'stock_actual',
        'estado',
    ];

    // Relaciones
    public function categoriaInventario(): BelongsTo
    {
        return $this->belongsTo(CategoriaInventario::class, 'categoria_inventario_id');
    }

    public function movimientos(): HasMany
    {
        return $this->hasMany(MovimientoInventario::class, 'item_id');
    }
}

