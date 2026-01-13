<?php

namespace App\Http\Controllers\Api\Jugadores;

use App\Http\Controllers\Controller;
use App\Http\Requests\Jugadores\StoreAsistenciaRequest;
use App\Http\Requests\Jugadores\UpdateAsistenciaRequest;
use App\Models\Jugador\Asistencia;
use App\Services\Jugadores\Contracts\AsistenciaServiceInterface;
use App\Traits\ApiResponse;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AsistenciaController extends Controller
{
    use ApiResponse;

    public function __construct(
        private readonly AsistenciaServiceInterface $asistenciaService
    ) {
    }

    public function index(): JsonResponse
    {
        $this->authorize('viewAny', Asistencia::class);

        $asistencias = $this->asistenciaService->getAll();

        return $this->successResponse($asistencias, 'Asistencias obtenidas exitosamente');
    }

    public function show(int $id): JsonResponse
    {
        try {
            $asistencia = $this->asistenciaService->getById($id);
            $this->authorize('view', $asistencia);

            return $this->successResponse($asistencia, 'Asistencia obtenida exitosamente');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Asistencia no encontrada');
        }
    }

    public function store(StoreAsistenciaRequest $request): JsonResponse
    {
        $this->authorize('create', Asistencia::class);

        try {
            $asistencia = $this->asistenciaService->create($request->validated());

            return $this->successResponse($asistencia, 'Asistencia creada exitosamente', 201);
        } catch (\Exception $e) {
            return $this->errorResponse('Error al crear asistencia: ' . $e->getMessage(), 500);
        }
    }

    public function update(UpdateAsistenciaRequest $request, int $id): JsonResponse
    {
        try {
            $asistencia = $this->asistenciaService->getById($id);
            $this->authorize('update', $asistencia);

            $asistencia = $this->asistenciaService->update($id, $request->validated());

            return $this->successResponse($asistencia, 'Asistencia actualizada exitosamente');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Asistencia no encontrada');
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $asistencia = $this->asistenciaService->getById($id);
            $this->authorize('delete', $asistencia);

            $this->asistenciaService->delete($id);

            return $this->successResponse(null, 'Asistencia eliminada exitosamente');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Asistencia no encontrada');
        }
    }

    public function byJugador(int $jugadorId): JsonResponse
    {
        $this->authorize('viewAny', Asistencia::class);

        $asistencias = $this->asistenciaService->getByJugador($jugadorId);

        return $this->successResponse($asistencias, 'Asistencias del jugador obtenidas exitosamente');
    }

    public function byFecha(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Asistencia::class);

        $fecha = $request->get('fecha');
        
        if (!$fecha) {
            return $this->errorResponse('El parámetro fecha es requerido', 400);
        }

        try {
            $fechaCarbon = Carbon::parse($fecha);
            $asistencias = $this->asistenciaService->getByFecha($fechaCarbon);

            return $this->successResponse($asistencias, 'Asistencias de la fecha obtenidas exitosamente');
        } catch (\Exception $e) {
            return $this->errorResponse('Error al procesar la fecha: ' . $e->getMessage(), 400);
        }
    }

    public function byJugadorRangoFechas(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Asistencia::class);

        $jugadorId = $request->get('jugador_id');
        $fechaInicio = $request->get('fecha_inicio');
        $fechaFin = $request->get('fecha_fin');
        
        if (!$jugadorId || !$fechaInicio || !$fechaFin) {
            return $this->errorResponse('Los parámetros jugador_id, fecha_inicio y fecha_fin son requeridos', 400);
        }

        try {
            $fechaInicioCarbon = Carbon::parse($fechaInicio);
            $fechaFinCarbon = Carbon::parse($fechaFin);
            $asistencias = $this->asistenciaService->getByJugadorRangoFechas($jugadorId, $fechaInicioCarbon, $fechaFinCarbon);

            return $this->successResponse($asistencias, 'Asistencias del rango de fechas obtenidas exitosamente');
        } catch (\Exception $e) {
            return $this->errorResponse('Error al procesar las fechas: ' . $e->getMessage(), 400);
        }
    }
}

