<?php

namespace App\Providers;

use App\Services\Categorias\CategoriaService;
use App\Services\Categorias\Contracts\CategoriaServiceInterface;
use App\Services\Cuotas\Contracts\CuotaServiceInterface;
use App\Services\Cuotas\CuotaService;
use App\Services\Equipos\Contracts\EquipoServiceInterface;
use App\Services\Equipos\EquipoService;
use App\Services\Inventario\CategoriaInventarioService;
use App\Services\Inventario\Contracts\CategoriaInventarioServiceInterface;
use App\Services\Inventario\Contracts\InventarioItemServiceInterface;
use App\Services\Inventario\Contracts\MovimientoInventarioServiceInterface;
use App\Services\Inventario\InventarioItemService;
use App\Services\Inventario\MovimientoInventarioService;
use App\Services\Jugadores\AsistenciaService;
use App\Services\Jugadores\Contracts\AsistenciaServiceInterface;
use App\Services\Jugadores\Contracts\JugadorServiceInterface;
use App\Services\Jugadores\Contracts\LesionServiceInterface;
use App\Services\Jugadores\JugadorService;
use App\Services\Jugadores\LesionService;
use App\Services\Notificaciones\Contracts\NotificacionServiceInterface;
use App\Services\Notificaciones\NotificacionService;
use App\Services\Pagos\Contracts\PagoJugadorServiceInterface;
use App\Services\Pagos\PagoJugadorService;
use App\Services\Partidos\AlineacionService;
use App\Services\Partidos\Contracts\AlineacionServiceInterface;
use App\Services\Partidos\Contracts\DetallePartidoServiceInterface;
use App\Services\Partidos\Contracts\EstadisticaPartidoServiceInterface;
use App\Services\Partidos\Contracts\PartidoServiceInterface;
use App\Services\Partidos\DetallePartidoService;
use App\Services\Partidos\EstadisticaPartidoService;
use App\Services\Partidos\PartidoService;
use App\Services\TokenRecuperacion\Contracts\TokenRecuperacionServiceInterface;
use App\Services\TokenRecuperacion\TokenRecuperacionService;
use App\Services\Torneos\Contracts\InscripcionTorneoServiceInterface;
use App\Services\Torneos\Contracts\TorneoServiceInterface;
use App\Services\Torneos\InscripcionTorneoService;
use App\Services\Torneos\TorneoService;
use App\Services\Auth\AuthService;
use App\Services\Auth\Contracts\AuthServiceInterface;
use App\Services\Usuarios\AcudienteService;
use App\Services\Usuarios\Contracts\AcudienteServiceInterface;
use App\Services\Usuarios\Contracts\EntrenadorServiceInterface;
use App\Services\Usuarios\Contracts\FotoUsuarioServiceInterface;
use App\Services\Usuarios\Contracts\UsuarioServiceInterface;
use App\Services\Usuarios\EntrenadorService;
use App\Services\Usuarios\FotoUsuarioService;
use App\Services\Usuarios\UsuarioService;
use App\Services\Canchas\CanchaService;
use App\Services\Canchas\Contracts\CanchaServiceInterface;
use App\Services\Entrenamientos\EntrenamientoService;
use App\Services\Entrenamientos\Contracts\EntrenamientoServiceInterface;
use Illuminate\Support\ServiceProvider;

class ServiceServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // Auth
        $this->app->bind(AuthServiceInterface::class, AuthService::class);

        // Usuarios
        $this->app->bind(UsuarioServiceInterface::class, UsuarioService::class);
        $this->app->bind(AcudienteServiceInterface::class, AcudienteService::class);
        $this->app->bind(EntrenadorServiceInterface::class, EntrenadorService::class);
        $this->app->bind(FotoUsuarioServiceInterface::class, FotoUsuarioService::class);

        // Token Recuperación
        $this->app->bind(TokenRecuperacionServiceInterface::class, TokenRecuperacionService::class);

        // Jugadores
        $this->app->bind(JugadorServiceInterface::class, JugadorService::class);
        $this->app->bind(AsistenciaServiceInterface::class, AsistenciaService::class);
        $this->app->bind(LesionServiceInterface::class, LesionService::class);

        // Equipos y Categorías
        $this->app->bind(EquipoServiceInterface::class, EquipoService::class);
        $this->app->bind(CategoriaServiceInterface::class, CategoriaService::class);

        // Cuotas y Pagos
        $this->app->bind(CuotaServiceInterface::class, CuotaService::class);
        $this->app->bind(PagoJugadorServiceInterface::class, PagoJugadorService::class);

        // Torneos y Partidos
        $this->app->bind(TorneoServiceInterface::class, TorneoService::class);
        $this->app->bind(InscripcionTorneoServiceInterface::class, InscripcionTorneoService::class);
        $this->app->bind(PartidoServiceInterface::class, PartidoService::class);
        $this->app->bind(DetallePartidoServiceInterface::class, DetallePartidoService::class);
        $this->app->bind(AlineacionServiceInterface::class, AlineacionService::class);
        $this->app->bind(EstadisticaPartidoServiceInterface::class, EstadisticaPartidoService::class);

        // Inventario
        $this->app->bind(InventarioItemServiceInterface::class, InventarioItemService::class);
        $this->app->bind(CategoriaInventarioServiceInterface::class, CategoriaInventarioService::class);
        $this->app->bind(MovimientoInventarioServiceInterface::class, MovimientoInventarioService::class);

        // Notificaciones
        $this->app->bind(NotificacionServiceInterface::class, NotificacionService::class);

        // Canchas y Entrenamientos
        $this->app->bind(CanchaServiceInterface::class, CanchaService::class);
        $this->app->bind(EntrenamientoServiceInterface::class, EntrenamientoService::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}

