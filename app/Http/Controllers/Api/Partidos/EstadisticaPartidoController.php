<?php

namespace App\Http\Controllers\Api\Partidos;

use App\Http\Controllers\Controller;
use App\Http\Requests\Partidos\StoreEstadisticaPartidoRequest;
use App\Http\Requests\Partidos\UpdateEstadisticaPartidoRequest;
use App\Models\Partido\EstadisticaPartido;
use App\Services\Partidos\Contracts\EstadisticaPartidoServiceInterface;
use App\Traits\ApiResponse;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EstadisticaPartidoController extends Controller
{
    use ApiResponse;

    public function __construct(
        private readonly EstadisticaPartidoServiceInterface $estadisticaPartidoService
    ) {
    }

    public function index(): JsonResponse
    {
        $this->authorize('viewAny', EstadisticaPartido::class);

        $estadisticas = $this->estadisticaPartidoService->getAll();

        return $this->successResponse($estadisticas, 'Estadísticas obtenidas exitosamente');
    }

    public function show(int $id): JsonResponse
    {
        try {
            $estadistica = $this->estadisticaPartidoService->getById($id);
            $this->authorize('view', $estadistica);

            return $this->successResponse($estadistica, 'Estadística obtenida exitosamente');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Estadística no encontrada');
        }
    }

    public function store(StoreEstadisticaPartidoRequest $request): JsonResponse
    {
        $this->authorize('create', EstadisticaPartido::class);

        try {
            $estadistica = $this->estadisticaPartidoService->create($request->validated());

            return $this->successResponse($estadistica, 'Estadística creada exitosamente', 201);
        } catch (\Exception $e) {
            return $this->errorResponse('Error al crear estadística: ' . $e->getMessage(), 500);
        }
    }

    public function update(UpdateEstadisticaPartidoRequest $request, int $id): JsonResponse
    {
        try {
            $estadistica = $this->estadisticaPartidoService->getById($id);
            $this->authorize('update', $estadistica);

            $estadistica = $this->estadisticaPartidoService->update($id, $request->validated());

            return $this->successResponse($estadistica, 'Estadística actualizada exitosamente');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Estadística no encontrada');
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $estadistica = $this->estadisticaPartidoService->getById($id);
            $this->authorize('delete', $estadistica);

            $this->estadisticaPartidoService->delete($id);

            return $this->successResponse(null, 'Estadística eliminada exitosamente');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Estadística no encontrada');
        }
    }

    public function byPartido(int $partidoId): JsonResponse
    {
        $this->authorize('viewAny', EstadisticaPartido::class);

        $estadisticas = $this->estadisticaPartidoService->getByPartido($partidoId);

        return $this->successResponse($estadisticas, 'Estadísticas del partido obtenidas exitosamente');
    }

    public function byJugador(int $jugadorId, Request $request): JsonResponse
    {
        $this->authorize('viewAny', EstadisticaPartido::class);

        $fechaInicio = $request->get('fecha_inicio') ? Carbon::parse($request->get('fecha_inicio')) : null;
        $fechaFin = $request->get('fecha_fin') ? Carbon::parse($request->get('fecha_fin')) : null;

        try {
            $estadisticas = $this->estadisticaPartidoService->getByJugadorRangoFechas($jugadorId, $fechaInicio, $fechaFin);

            // Calcular totales
            $totales = [
                'goles' => $estadisticas->sum('goles'),
                'asistencias' => $estadisticas->sum('asistencias'),
                'tarjetas_amarillas' => $estadisticas->sum('tarjetas_amarillas'),
                'tarjetas_rojas' => $estadisticas->sum('tarjetas_rojas'),
                'total_partidos' => $estadisticas->count(),
            ];

            return $this->successResponse([
                'estadisticas' => $estadisticas,
                'totales' => $totales,
            ], 'Estadísticas del jugador obtenidas exitosamente');
        } catch (\Exception $e) {
            return $this->errorResponse('Error al obtener estadísticas: ' . $e->getMessage(), 500);
        }
    }
}

