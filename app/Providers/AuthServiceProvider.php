<?php

namespace App\Providers;

use App\Models\Usuario\Usuario;
use App\Models\Usuario\FotoUsuario;
use App\Models\Notificacion\Notificacion;
use App\Models\Jugador\Jugador;
use App\Models\Jugador\Asistencia;
use App\Models\Pago\PagoJugador;
use App\Models\Jugador\Lesion;
use App\Models\Partido\Alineacion;
use App\Models\Partido\EstadisticaPartido;
use App\Models\Equipo\Equipo;
use App\Models\Partido\Partido;
use App\Models\Partido\DetallePartido;
use App\Models\Torneo\Torneo;
use App\Models\Usuario\Entrenador;
use App\Models\Cancha\Cancha;
use App\Models\Entrenamiento\Entrenamiento;
use App\Policies\UsuarioPolicy\UsuarioPolicy;
use App\Policies\UsuarioPolicy\FotoUsuarioPolicy;
use App\Policies\NotificacionPolicy\NotificacionPolicy;
use App\Policies\JugadorPolicy\JugadorPolicy;
use App\Policies\JugadorPolicy\AsistenciaPolicy;
use App\Policies\JugadorPolicy\PagoJugadorPolicy;
use App\Policies\JugadorPolicy\LesionPolicy;
use App\Policies\JugadorPolicy\AlineacionPolicy;
use App\Policies\JugadorPolicy\EquipoPolicy as JugadorEquipoPolicy;
use App\Policies\JugadorPolicy\PartidoPolicy;
use App\Policies\JugadorPolicy\DetallePartidoPolicy;
use App\Policies\JugadorPolicy\TorneoPolicy;
use App\Policies\PartidoPolicy\EstadisticaPartidoPolicy;
use App\Policies\CanchaPolicy\CanchaPolicy;
use App\Policies\EntrenamientoPolicy\EntrenamientoPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Usuario::class => UsuarioPolicy::class,
        FotoUsuario::class => FotoUsuarioPolicy::class,
        Notificacion::class => NotificacionPolicy::class,
        Jugador::class => JugadorPolicy::class,
        Asistencia::class => AsistenciaPolicy::class,
        PagoJugador::class => PagoJugadorPolicy::class,
        Lesion::class => LesionPolicy::class,
        Alineacion::class => AlineacionPolicy::class,
        EstadisticaPartido::class => EstadisticaPartidoPolicy::class,
        Equipo::class => JugadorEquipoPolicy::class,
        Partido::class => PartidoPolicy::class,
        DetallePartido::class => DetallePartidoPolicy::class,
        Torneo::class => TorneoPolicy::class,
        Cancha::class => CanchaPolicy::class,
        Entrenamiento::class => EntrenamientoPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        //
    }
}

