<?php

namespace App\Models\Usuario;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Tymon\JWTAuth\Contracts\JWTSubject;
use App\Models\Jugador\Jugador;
use App\Models\Inventario\MovimientoInventario;
use App\Models\Notificacion\Notificacion;
use App\Models\TokenRecuperacion\TokenRecuperacion;

class Usuario extends Authenticatable implements JWTSubject
{
    use HasFactory;

    protected $table = 'usuarios';

    protected $fillable = [
        'nombre',
        'email',
        'telefono',
        'password',
        'rol',
        'estado',
        'fecha_creacion',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'fecha_creacion' => 'date',
        'password' => 'hashed',
    ];

    // Relaciones
    public function fotos(): HasMany
    {
        return $this->hasMany(FotoUsuario::class, 'usuario_id');
    }

    public function tokenRecuperacion(): HasOne
    {
        return $this->hasOne(TokenRecuperacion::class, 'usuario_id');
    }

    public function acudiente(): HasOne
    {
        return $this->hasOne(Acudiente::class, 'usuario_id');
    }

    public function entrenador(): HasOne
    {
        return $this->hasOne(Entrenador::class, 'usuario_id');
    }

    public function jugador(): HasOne
    {
        return $this->hasOne(Jugador::class, 'usuario_id');
    }

    public function movimientosInventario(): HasMany
    {
        return $this->hasMany(MovimientoInventario::class, 'usuario_id');
    }

    public function notificaciones(): HasMany
    {
        return $this->hasMany(Notificacion::class, 'usuario_id');
    }

    /**
     * Get the identifier that will be stored in the subject claim of the JWT.
     *
     * @return mixed
     */
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    /**
     * Return a key value array, containing any custom claims to be added to the JWT.
     *
     * @return array
     */
    public function getJWTCustomClaims()
    {
        return [
            'rol' => $this->rol,
            'email' => $this->email,
        ];
    }
}

