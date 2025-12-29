<?php

namespace App\Models\Inventario;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CategoriaInventario extends Model
{
    use HasFactory;

    protected $table = 'categorias_inventario';

    protected $fillable = [
        'nombre',
        'descripcion',
    ];

    // Relaciones
    public function inventarioItems(): HasMany
    {
        return $this->hasMany(InventarioItem::class, 'categoria_inventario_id');
    }
}

