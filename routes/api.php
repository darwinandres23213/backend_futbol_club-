<?php

use App\Http\Controllers\Api\Auth\AuthController;
use App\Http\Controllers\Api\Usuarios\UsuarioController;
use App\Http\Controllers\Api\Usuarios\EntrenadorController;
use App\Http\Controllers\Api\Usuarios\AcudienteController;
use App\Http\Controllers\Api\Usuarios\FotoUsuarioController;
use App\Http\Controllers\Api\Jugadores\JugadorController;
use App\Http\Controllers\Api\Jugadores\AsistenciaController;
use App\Http\Controllers\Api\Jugadores\LesionController;
use App\Http\Controllers\Api\Equipos\EquipoController;
use App\Http\Controllers\Api\Categorias\CategoriaController;
use App\Http\Controllers\Api\Cuotas\CuotaController;
use App\Http\Controllers\Api\Torneos\TorneoController;
use App\Http\Controllers\Api\Torneos\InscripcionTorneoController;
use App\Http\Controllers\Api\Partidos\PartidoController;
use App\Http\Controllers\Api\Partidos\AlineacionController;
use App\Http\Controllers\Api\Partidos\DetallePartidoController;
use App\Http\Controllers\Api\Partidos\EstadisticaPartidoController;
use App\Http\Controllers\Api\Pagos\PagoJugadorController;
use App\Http\Controllers\Api\Inventario\InventarioItemController;
use App\Http\Controllers\Api\Inventario\CategoriaInventarioController;
use App\Http\Controllers\Api\Inventario\MovimientoInventarioController;
use App\Http\Controllers\Api\Notificaciones\NotificacionController;
use App\Http\Controllers\Api\Canchas\CanchaController;
use App\Http\Controllers\Api\Entrenamientos\EntrenamientoController;
use App\Http\Controllers\Api\UploadController;
use Illuminate\Support\Facades\Route;

// Rutas públicas (sin autenticación)
Route::prefix('v1')->group(function () {
    Route::post('/login', [AuthController::class, 'login'])->name('api.login');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::prefix('v1')->middleware(['auth:api'])->group(function () {
    // Autenticación
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/refresh', [AuthController::class, 'refresh']);
    Route::get('/me', [AuthController::class, 'me']);

    // Notificaciones (cada usuario ve las suyas)
    Route::get('/notificaciones', [NotificacionController::class, 'index']);
    Route::get('/notificaciones/{id}', [NotificacionController::class, 'show']);
    Route::put('/notificaciones/{id}/marcar-leida', [NotificacionController::class, 'marcarComoLeida']);
    Route::post('/notificaciones/marcar-todas-leidas', [NotificacionController::class, 'marcarTodasComoLeidas']);
    Route::delete('/notificaciones/{id}', [NotificacionController::class, 'destroy']);

    // Categorías (solo lectura para todos)
    Route::get('/categorias', [CategoriaController::class, 'index']);
    Route::get('/categorias/{id}', [CategoriaController::class, 'show']);
    Route::get('/categorias/buscar/edad', [CategoriaController::class, 'byEdad']);

    // Cuotas (solo lectura para todos)
    Route::get('/cuotas', [CuotaController::class, 'index']);
    Route::get('/cuotas/{id}', [CuotaController::class, 'show']);
    Route::get('/cuotas/categoria/{categoriaId}', [CuotaController::class, 'byCategoria']);
    Route::get('/cuotas/activa/categoria', [CuotaController::class, 'activaByCategoria']);

    // Canchas (solo lectura para entrenadores)
    Route::get('/canchas', [CanchaController::class, 'index']);
    Route::get('/canchas/{id}', [CanchaController::class, 'show']);
    Route::get('/canchas/tipo/{tipo}', [CanchaController::class, 'byTipo']);

    // Entrenamientos (lectura para jugadores)
    Route::get('/entrenamientos', [EntrenamientoController::class, 'index']);
    Route::get('/entrenamientos/{id}', [EntrenamientoController::class, 'show']);
    Route::get('/entrenamientos/equipo/{equipoId}', [EntrenamientoController::class, 'byEquipo']);
    Route::get('/entrenamientos/entrenador/{entrenadorId}', [EntrenamientoController::class, 'byEntrenador']);
    Route::get('/entrenamientos/cancha/{canchaId}', [EntrenamientoController::class, 'byCancha']);
    Route::get('/entrenamientos/fecha', [EntrenamientoController::class, 'byFecha']);
    Route::get('/entrenamientos/rango-fechas', [EntrenamientoController::class, 'byRangoFechas']);

    // Upload de archivos (para todos los usuarios autenticados)
    Route::post('/upload', [UploadController::class, 'upload']);
    Route::delete('/upload', [UploadController::class, 'delete']);
});

// ============================================
// RUTAS DE ADMINISTRACIÓN (admin, directivo)
// ============================================
Route::prefix('v1')->middleware(['auth:api', 'admin.directivo'])->group(function () {
    // Usuarios
    Route::apiResource('usuarios', UsuarioController::class);

    // Entrenadores
    Route::apiResource('entrenadores', EntrenadorController::class);
    Route::get('/entrenadores/usuario/{usuarioId}', [EntrenadorController::class, 'byUsuario']);
    Route::get('/entrenadores/licencia', [EntrenadorController::class, 'byLicencia']);

    // Acudientes
    Route::apiResource('acudientes', AcudienteController::class);
    Route::get('/acudientes/usuario/{usuarioId}', [AcudienteController::class, 'byUsuario']);

    // Categorías (CRUD completo)
    Route::post('/categorias', [CategoriaController::class, 'store']);
    Route::put('/categorias/{id}', [CategoriaController::class, 'update']);
    Route::delete('/categorias/{id}', [CategoriaController::class, 'destroy']);

    // Cuotas (CRUD completo)
    Route::post('/cuotas', [CuotaController::class, 'store']);
    Route::put('/cuotas/{id}', [CuotaController::class, 'update']);
    Route::delete('/cuotas/{id}', [CuotaController::class, 'destroy']);

    // Inventario
    Route::apiResource('inventario/items', InventarioItemController::class);
    Route::get('/inventario/items/categoria/{categoriaId}', [InventarioItemController::class, 'byCategoria']);
    Route::get('/inventario/items/estado', [InventarioItemController::class, 'byEstado']);
    Route::get('/inventario/items/stock-bajo', [InventarioItemController::class, 'stockBajo']);
    Route::put('/inventario/items/{id}/stock', [InventarioItemController::class, 'updateStock']);

    Route::apiResource('inventario/categorias', CategoriaInventarioController::class);

    Route::apiResource('inventario/movimientos', MovimientoInventarioController::class);
    Route::get('/inventario/movimientos/item/{itemId}', [MovimientoInventarioController::class, 'byItem']);
    Route::get('/inventario/movimientos/usuario/{usuarioId}', [MovimientoInventarioController::class, 'byUsuario']);
    Route::get('/inventario/movimientos/tipo', [MovimientoInventarioController::class, 'byTipo']);
    Route::get('/inventario/movimientos/fecha', [MovimientoInventarioController::class, 'byFecha']);
    Route::get('/inventario/movimientos/rango-fechas', [MovimientoInventarioController::class, 'byRangoFechas']);

    // Torneos
    Route::apiResource('torneos', TorneoController::class);
    Route::get('/torneos/temporada', [TorneoController::class, 'byTemporada']);

    // Inscripciones Torneo
    Route::apiResource('inscripciones-torneo', InscripcionTorneoController::class);
    Route::get('/inscripciones-torneo/torneo/{torneoId}', [InscripcionTorneoController::class, 'byTorneo']);
    Route::get('/inscripciones-torneo/equipo/{equipoId}', [InscripcionTorneoController::class, 'byEquipo']);
    Route::get('/inscripciones-torneo/torneo-equipo', [InscripcionTorneoController::class, 'byTorneoEquipo']);

    // Partidos
    Route::apiResource('partidos', PartidoController::class);
    Route::get('/partidos/torneo/{torneoId}', [PartidoController::class, 'byTorneo']);
    Route::get('/partidos/fecha', [PartidoController::class, 'byFecha']);
    Route::get('/partidos/rango-fechas', [PartidoController::class, 'byRangoFechas']);

    // Detalles Partido
    Route::apiResource('detalles-partido', DetallePartidoController::class);
    Route::get('/detalles-partido/partido/{partidoId}', [DetallePartidoController::class, 'byPartido']);
    Route::get('/detalles-partido/equipo/{equipoId}', [DetallePartidoController::class, 'byEquipo']);

    // Alineaciones
    Route::apiResource('alineaciones', AlineacionController::class);
    Route::get('/alineaciones/partido/{partidoId}', [AlineacionController::class, 'byPartido']);
    Route::get('/alineaciones/jugador/{jugadorId}', [AlineacionController::class, 'byJugador']);

    // Estadísticas de Partido
    Route::apiResource('estadisticas-partido', EstadisticaPartidoController::class);
    Route::get('/estadisticas-partido/partido/{partidoId}', [EstadisticaPartidoController::class, 'byPartido']);
    Route::get('/estadisticas-partido/jugador/{jugadorId}', [EstadisticaPartidoController::class, 'byJugador']);

    // Equipos
    Route::apiResource('equipos', EquipoController::class);
    Route::get('/equipos/categoria/{categoriaId}', [EquipoController::class, 'byCategoria']);
    Route::get('/equipos/entrenador/{entrenadorId}', [EquipoController::class, 'byEntrenador']);

    // Jugadores
    Route::apiResource('jugadores', JugadorController::class);
    Route::get('/jugadores/equipo/{equipoId}', [JugadorController::class, 'byEquipo']);
    Route::get('/jugadores/acudiente/{acudienteId}', [JugadorController::class, 'byAcudiente']);

    // Pagos
    Route::apiResource('pagos', PagoJugadorController::class);
    Route::get('/pagos/jugador/{jugadorId}', [PagoJugadorController::class, 'byJugador']);
    Route::get('/pagos/cuota/{cuotaId}', [PagoJugadorController::class, 'byCuota']);
    Route::get('/pagos/mes-anio', [PagoJugadorController::class, 'byMesAnio']);
    Route::get('/pagos/jugador-mes-anio', [PagoJugadorController::class, 'byJugadorMesAnio']);

    // Asistencias
    Route::apiResource('asistencias', AsistenciaController::class);
    Route::get('/asistencias/jugador/{jugadorId}', [AsistenciaController::class, 'byJugador']);
    Route::get('/asistencias/fecha', [AsistenciaController::class, 'byFecha']);
    Route::get('/asistencias/jugador-rango-fechas', [AsistenciaController::class, 'byJugadorRangoFechas']);

    // Lesiones
    Route::apiResource('lesiones', LesionController::class);
    Route::get('/lesiones/jugador/{jugadorId}', [LesionController::class, 'byJugador']);
    Route::get('/lesiones/jugador/{jugadorId}/activas', [LesionController::class, 'activasByJugador']);

    // Fotos Usuario
    Route::apiResource('fotos-usuario', FotoUsuarioController::class);
    Route::get('/fotos-usuario/usuario/{usuarioId}', [FotoUsuarioController::class, 'byUsuario']);
    Route::get('/fotos-usuario/usuario/{usuarioId}/principal', [FotoUsuarioController::class, 'principalByUsuario']);
    Route::post('/fotos-usuario/marcar-principal', [FotoUsuarioController::class, 'marcarComoPrincipal']);

    // Notificaciones (crear y gestionar)
    Route::post('/notificaciones', [NotificacionController::class, 'store']);
    Route::put('/notificaciones/{id}', [NotificacionController::class, 'update']);
    Route::get('/notificaciones/usuario/{usuarioId}', [NotificacionController::class, 'byUsuario']);
    Route::get('/notificaciones/usuario/{usuarioId}/no-leidas', [NotificacionController::class, 'noLeidas']);

    // Canchas (CRUD completo)
    Route::apiResource('canchas', CanchaController::class);
    Route::get('/canchas/tipo/{tipo}', [CanchaController::class, 'byTipo']);

    // Entrenamientos (CRUD completo)
    Route::apiResource('entrenamientos', EntrenamientoController::class);
    Route::get('/entrenamientos/equipo/{equipoId}', [EntrenamientoController::class, 'byEquipo']);
    Route::get('/entrenamientos/entrenador/{entrenadorId}', [EntrenamientoController::class, 'byEntrenador']);
    Route::get('/entrenamientos/cancha/{canchaId}', [EntrenamientoController::class, 'byCancha']);
    Route::get('/entrenamientos/fecha', [EntrenamientoController::class, 'byFecha']);
    Route::get('/entrenamientos/rango-fechas', [EntrenamientoController::class, 'byRangoFechas']);
});


Route::prefix('v1')->middleware(['auth:api', 'entrenador'])->group(function () {
    // Equipos (sus equipos)
    Route::get('/equipos', [EquipoController::class, 'index']);
    Route::get('/equipos/{id}', [EquipoController::class, 'show']);

    // Jugadores (de sus equipos)
    Route::get('/jugadores', [JugadorController::class, 'index']);
    Route::get('/jugadores/{id}', [JugadorController::class, 'show']);
    Route::put('/jugadores/{id}', [JugadorController::class, 'update']);

    // Partidos (de sus equipos)
    Route::get('/partidos', [PartidoController::class, 'index']);
    Route::get('/partidos/{id}', [PartidoController::class, 'show']);
    Route::post('/partidos', [PartidoController::class, 'store']);
    Route::put('/partidos/{id}', [PartidoController::class, 'update']);

    // Asistencias (de sus jugadores)
    Route::get('/asistencias', [AsistenciaController::class, 'index']);
    Route::get('/asistencias/{id}', [AsistenciaController::class, 'show']);
    Route::post('/asistencias', [AsistenciaController::class, 'store']);
    Route::put('/asistencias/{id}', [AsistenciaController::class, 'update']);

    // Lesiones (de sus jugadores)
    Route::get('/lesiones', [LesionController::class, 'index']);
    Route::get('/lesiones/{id}', [LesionController::class, 'show']);
    Route::post('/lesiones', [LesionController::class, 'store']);
    Route::put('/lesiones/{id}', [LesionController::class, 'update']);

    // Alineaciones (de sus partidos)
    Route::get('/alineaciones', [AlineacionController::class, 'index']);
    Route::get('/alineaciones/{id}', [AlineacionController::class, 'show']);
    Route::post('/alineaciones', [AlineacionController::class, 'store']);
    Route::put('/alineaciones/{id}', [AlineacionController::class, 'update']);

    // Estadísticas de Partido (de sus partidos)
    Route::get('/estadisticas-partido', [EstadisticaPartidoController::class, 'index']);
    Route::get('/estadisticas-partido/{id}', [EstadisticaPartidoController::class, 'show']);
    Route::post('/estadisticas-partido', [EstadisticaPartidoController::class, 'store']);
    Route::put('/estadisticas-partido/{id}', [EstadisticaPartidoController::class, 'update']);
    Route::delete('/estadisticas-partido/{id}', [EstadisticaPartidoController::class, 'destroy']);
    Route::get('/estadisticas-partido/partido/{partidoId}', [EstadisticaPartidoController::class, 'byPartido']);
    Route::get('/estadisticas-partido/jugador/{jugadorId}', [EstadisticaPartidoController::class, 'byJugador']);

    // Torneos (donde participan sus equipos)
    Route::get('/torneos', [TorneoController::class, 'index']);
    Route::get('/torneos/{id}', [TorneoController::class, 'show']);

    // Canchas (solo consulta)
    Route::get('/canchas', [CanchaController::class, 'index']);
    Route::get('/canchas/{id}', [CanchaController::class, 'show']);
    Route::get('/canchas/tipo/{tipo}', [CanchaController::class, 'byTipo']);

    // Entrenamientos (asignar, editar, etc.)
    Route::get('/entrenamientos', [EntrenamientoController::class, 'index']);
    Route::get('/entrenamientos/{id}', [EntrenamientoController::class, 'show']);
    Route::post('/entrenamientos', [EntrenamientoController::class, 'store']);
    Route::put('/entrenamientos/{id}', [EntrenamientoController::class, 'update']);
    Route::delete('/entrenamientos/{id}', [EntrenamientoController::class, 'destroy']);
    Route::get('/entrenamientos/equipo/{equipoId}', [EntrenamientoController::class, 'byEquipo']);
    Route::get('/entrenamientos/entrenador/{entrenadorId}', [EntrenamientoController::class, 'byEntrenador']);
    Route::get('/entrenamientos/cancha/{canchaId}', [EntrenamientoController::class, 'byCancha']);
    Route::get('/entrenamientos/fecha', [EntrenamientoController::class, 'byFecha']);
    Route::get('/entrenamientos/rango-fechas', [EntrenamientoController::class, 'byRangoFechas']);
});

// ============================================
// RUTAS DE JUGADOR (jugador)
// Las policies validan acceso granular
// ============================================
Route::prefix('v1')->middleware(['auth:api', 'jugador'])->group(function () {
    // Jugador (solo su perfil)
    Route::get('/jugadores/{id}', [JugadorController::class, 'show']);
    Route::put('/jugadores/{id}', [JugadorController::class, 'update']);

    // Equipo (su equipo)
    Route::get('/equipos/{id}', [EquipoController::class, 'show']);

    // Partidos (donde participa)
    Route::get('/partidos', [PartidoController::class, 'index']);
    Route::get('/partidos/{id}', [PartidoController::class, 'show']);

    // Estadísticas de Partido (sus estadísticas)
    Route::get('/estadisticas-partido', [EstadisticaPartidoController::class, 'index']);
    Route::get('/estadisticas-partido/{id}', [EstadisticaPartidoController::class, 'show']);
    Route::get('/estadisticas-partido/jugador/{jugadorId}', [EstadisticaPartidoController::class, 'byJugador']);

    // Asistencias (sus asistencias)
    Route::get('/asistencias', [AsistenciaController::class, 'index']);
    Route::get('/asistencias/{id}', [AsistenciaController::class, 'show']);

    // Lesiones (sus lesiones)
    Route::get('/lesiones', [LesionController::class, 'index']);
    Route::get('/lesiones/{id}', [LesionController::class, 'show']);

    // Pagos (sus pagos)
    Route::get('/pagos', [PagoJugadorController::class, 'index']);
    Route::get('/pagos/{id}', [PagoJugadorController::class, 'show']);

    // Torneos (donde participa)
    Route::get('/torneos', [TorneoController::class, 'index']);
    Route::get('/torneos/{id}', [TorneoController::class, 'show']);

    // Entrenamientos (solo ver información)
    Route::get('/entrenamientos', [EntrenamientoController::class, 'index']);
    Route::get('/entrenamientos/{id}', [EntrenamientoController::class, 'show']);
    Route::get('/entrenamientos/equipo/{equipoId}', [EntrenamientoController::class, 'byEquipo']);

    // Fotos (sus fotos)
    Route::get('/fotos-usuario', [FotoUsuarioController::class, 'index']);
    Route::get('/fotos-usuario/{id}', [FotoUsuarioController::class, 'show']);
    Route::post('/fotos-usuario', [FotoUsuarioController::class, 'store']);
    Route::put('/fotos-usuario/{id}', [FotoUsuarioController::class, 'update']);
    Route::delete('/fotos-usuario/{id}', [FotoUsuarioController::class, 'destroy']);
    Route::get('/fotos-usuario/usuario/{usuarioId}/principal', [FotoUsuarioController::class, 'principalByUsuario']);
    Route::post('/fotos-usuario/marcar-principal', [FotoUsuarioController::class, 'marcarComoPrincipal']);
});

// ============================================
// RUTAS DE ACUDIENTE (acudiente)
// Las policies validan acceso granular
// ============================================
Route::prefix('v1')->middleware(['auth:api', 'acudiente'])->group(function () {
    // Jugadores (sus hijos)
    Route::get('/jugadores', [JugadorController::class, 'index']);
    Route::get('/jugadores/{id}', [JugadorController::class, 'show']);

    // Equipos (de sus hijos)
    Route::get('/equipos/{id}', [EquipoController::class, 'show']);

    // Partidos (de sus hijos)
    Route::get('/partidos', [PartidoController::class, 'index']);
    Route::get('/partidos/{id}', [PartidoController::class, 'show']);

    // Estadísticas de Partido (de sus hijos)
    Route::get('/estadisticas-partido', [EstadisticaPartidoController::class, 'index']);
    Route::get('/estadisticas-partido/{id}', [EstadisticaPartidoController::class, 'show']);
    Route::get('/estadisticas-partido/jugador/{jugadorId}', [EstadisticaPartidoController::class, 'byJugador']);

    // Asistencias (de sus hijos)
    Route::get('/asistencias', [AsistenciaController::class, 'index']);
    Route::get('/asistencias/{id}', [AsistenciaController::class, 'show']);

    Route::get('/lesiones', [LesionController::class, 'index']);
    Route::get('/lesiones/{id}', [LesionController::class, 'show']);

    // Pagos (de sus hijos)
    Route::get('/pagos', [PagoJugadorController::class, 'index']);
    Route::get('/pagos/{id}', [PagoJugadorController::class, 'show']);
    Route::post('/pagos', [PagoJugadorController::class, 'store']);
    Route::put('/pagos/{id}', [PagoJugadorController::class, 'update']);

    // Torneos (donde participan sus hijos)
    Route::get('/torneos', [TorneoController::class, 'index']);
    Route::get('/torneos/{id}', [TorneoController::class, 'show']);

    // Fotos (de sus hijos)
    Route::get('/fotos-usuario', [FotoUsuarioController::class, 'index']);
    Route::get('/fotos-usuario/{id}', [FotoUsuarioController::class, 'show']);
    Route::post('/fotos-usuario', [FotoUsuarioController::class, 'store']);
    Route::put('/fotos-usuario/{id}', [FotoUsuarioController::class, 'update']);
    Route::delete('/fotos-usuario/{id}', [FotoUsuarioController::class, 'destroy']);
    Route::get('/fotos-usuario/usuario/{usuarioId}/principal', [FotoUsuarioController::class, 'principalByUsuario']);
    Route::post('/fotos-usuario/marcar-principal', [FotoUsuarioController::class, 'marcarComoPrincipal']);
});
