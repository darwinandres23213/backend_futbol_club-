<?php

namespace App\Models\Usuario;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FotoUsuario extends Model
{
    use HasFactory;

    protected $table = 'fotos_usuario';

    protected $fillable = [
        'usuario_id',
        'url_foto',
        'es_principal',
        'fecha_subida',
    ];

    protected $casts = [
        'es_principal' => 'boolean',
        'fecha_subida' => 'date',
    ];

    // Relaciones
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }
}

