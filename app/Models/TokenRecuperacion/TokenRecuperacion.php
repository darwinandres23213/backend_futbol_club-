<?php

namespace App\Models\TokenRecuperacion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Usuario\Usuario;

class TokenRecuperacion extends Model
{
    use HasFactory;

    protected $table = 'tokens_recuperacion';

    protected $fillable = [
        'usuario_id',
        'token',
        'fecha_creacion',
        'expira_en',
        'usado',
    ];

    protected $casts = [
        'fecha_creacion' => 'date',
        'expira_en' => 'date',
        'usado' => 'boolean',
    ];

    // Relaciones
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }
}

