<?php

namespace App\Providers;

use App\Repositories\Categorias\CategoriaRepository;
use App\Repositories\Categorias\Contracts\CategoriaRepositoryInterface;
use App\Repositories\Cuotas\Contracts\CuotaRepositoryInterface;
use App\Repositories\Cuotas\CuotaRepository;
use App\Repositories\Equipos\Contracts\EquipoRepositoryInterface;
use App\Repositories\Equipos\EquipoRepository;
use App\Repositories\Inventario\CategoriaInventarioRepository;
use App\Repositories\Inventario\Contracts\CategoriaInventarioRepositoryInterface;
use App\Repositories\Inventario\Contracts\InventarioItemRepositoryInterface;
use App\Repositories\Inventario\Contracts\MovimientoInventarioRepositoryInterface;
use App\Repositories\Inventario\InventarioItemRepository;
use App\Repositories\Inventario\MovimientoInventarioRepository;
use App\Repositories\Jugadores\AsistenciaRepository;
use App\Repositories\Jugadores\Contracts\AsistenciaRepositoryInterface;
use App\Repositories\Jugadores\Contracts\JugadorRepositoryInterface;
use App\Repositories\Jugadores\Contracts\LesionRepositoryInterface;
use App\Repositories\Jugadores\JugadorRepository;
use App\Repositories\Jugadores\LesionRepository;
use App\Repositories\Notificaciones\Contracts\NotificacionRepositoryInterface;
use App\Repositories\Notificaciones\NotificacionRepository;
use App\Repositories\Pagos\Contracts\PagoJugadorRepositoryInterface;
use App\Repositories\Pagos\PagoJugadorRepository;
use App\Repositories\Partidos\AlineacionRepository;
use App\Repositories\Partidos\Contracts\AlineacionRepositoryInterface;
use App\Repositories\Partidos\Contracts\DetallePartidoRepositoryInterface;
use App\Repositories\Partidos\Contracts\EstadisticaPartidoRepositoryInterface;
use App\Repositories\Partidos\Contracts\PartidoRepositoryInterface;
use App\Repositories\Partidos\DetallePartidoRepository;
use App\Repositories\Partidos\EstadisticaPartidoRepository;
use App\Repositories\Partidos\PartidoRepository;
use App\Repositories\Torneos\Contracts\InscripcionTorneoRepositoryInterface;
use App\Repositories\Torneos\Contracts\TorneoRepositoryInterface;
use App\Repositories\Torneos\InscripcionTorneoRepository;
use App\Repositories\Torneos\TorneoRepository;
use App\Repositories\TokenRecuperacion\Contracts\TokenRecuperacionRepositoryInterface;
use App\Repositories\TokenRecuperacion\TokenRecuperacionRepository;
use App\Repositories\Canchas\CanchaRepository;
use App\Repositories\Canchas\Contracts\CanchaRepositoryInterface;
use App\Repositories\Entrenamientos\EntrenamientoRepository;
use App\Repositories\Entrenamientos\Contracts\EntrenamientoRepositoryInterface;
use App\Repositories\Usuarios\AcudienteRepository;
use App\Repositories\Usuarios\Contracts\AcudienteRepositoryInterface;
use App\Repositories\Usuarios\Contracts\EntrenadorRepositoryInterface;
use App\Repositories\Usuarios\Contracts\FotoUsuarioRepositoryInterface;
use App\Repositories\Usuarios\Contracts\UsuarioRepositoryInterface;
use App\Repositories\Usuarios\EntrenadorRepository;
use App\Repositories\Usuarios\FotoUsuarioRepository;
use App\Repositories\Usuarios\UsuarioRepository;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // Usuarios
        $this->app->bind(UsuarioRepositoryInterface::class, UsuarioRepository::class);
        $this->app->bind(AcudienteRepositoryInterface::class, AcudienteRepository::class);
        $this->app->bind(EntrenadorRepositoryInterface::class, EntrenadorRepository::class);
        $this->app->bind(FotoUsuarioRepositoryInterface::class, FotoUsuarioRepository::class);

        // Token Recuperación
        $this->app->bind(TokenRecuperacionRepositoryInterface::class, TokenRecuperacionRepository::class);

        // Jugadores
        $this->app->bind(JugadorRepositoryInterface::class, JugadorRepository::class);
        $this->app->bind(AsistenciaRepositoryInterface::class, AsistenciaRepository::class);
        $this->app->bind(LesionRepositoryInterface::class, LesionRepository::class);

        // Equipos y Categorías
        $this->app->bind(EquipoRepositoryInterface::class, EquipoRepository::class);
        $this->app->bind(CategoriaRepositoryInterface::class, CategoriaRepository::class);

        // Cuotas y Pagos
        $this->app->bind(CuotaRepositoryInterface::class, CuotaRepository::class);
        $this->app->bind(PagoJugadorRepositoryInterface::class, PagoJugadorRepository::class);

        // Torneos y Partidos
        $this->app->bind(TorneoRepositoryInterface::class, TorneoRepository::class);
        $this->app->bind(InscripcionTorneoRepositoryInterface::class, InscripcionTorneoRepository::class);
        $this->app->bind(PartidoRepositoryInterface::class, PartidoRepository::class);
        $this->app->bind(DetallePartidoRepositoryInterface::class, DetallePartidoRepository::class);
        $this->app->bind(AlineacionRepositoryInterface::class, AlineacionRepository::class);
        $this->app->bind(EstadisticaPartidoRepositoryInterface::class, EstadisticaPartidoRepository::class);

        // Inventario
        $this->app->bind(InventarioItemRepositoryInterface::class, InventarioItemRepository::class);
        $this->app->bind(CategoriaInventarioRepositoryInterface::class, CategoriaInventarioRepository::class);
        $this->app->bind(MovimientoInventarioRepositoryInterface::class, MovimientoInventarioRepository::class);

        // Notificaciones
        $this->app->bind(NotificacionRepositoryInterface::class, NotificacionRepository::class);

        // Canchas y Entrenamientos
        $this->app->bind(CanchaRepositoryInterface::class, CanchaRepository::class);
        $this->app->bind(EntrenamientoRepositoryInterface::class, EntrenamientoRepository::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}

