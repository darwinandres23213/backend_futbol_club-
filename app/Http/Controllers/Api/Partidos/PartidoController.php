<?php

namespace App\Http\Controllers\Api\Partidos;

use App\Http\Controllers\Controller;
use App\Http\Requests\Torneos\StorePartidoRequest;
use App\Http\Requests\Torneos\UpdatePartidoRequest;
use App\Models\Partido\Partido;
use App\Services\Partidos\Contracts\PartidoServiceInterface;
use App\Traits\ApiResponse;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PartidoController extends Controller
{
    use ApiResponse;

    public function __construct(
        private readonly PartidoServiceInterface $partidoService
    ) {
    }

    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Partido::class);

        $perPage = $request->get('per_page');
        
        // Si no se especifica per_page, devolver todos los partidos
        if ($perPage === null) {
            $partidos = $this->partidoService->getAll();
            return $this->successResponse($partidos, 'Partidos obtenidos exitosamente');
        }

        $partidos = $this->partidoService->getPaginated((int) $perPage);
        return $this->successResponse($partidos, 'Partidos obtenidos exitosamente');
    }

    public function show(int $id): JsonResponse
    {
        try {
            $partido = $this->partidoService->getById($id);
            $this->authorize('view', $partido);

            return $this->successResponse($partido, 'Partido obtenido exitosamente');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Partido no encontrado');
        }
    }

    public function store(StorePartidoRequest $request): JsonResponse
    {
        $this->authorize('create', Partido::class);

        try {
            $partido = $this->partidoService->create($request->validated());

            return $this->successResponse($partido, 'Partido creado exitosamente', 201);
        } catch (\Exception $e) {
            return $this->errorResponse('Error al crear partido: ' . $e->getMessage(), 500);
        }
    }

    public function update(UpdatePartidoRequest $request, int $id): JsonResponse
    {
        try {
            $partido = $this->partidoService->getById($id);
            $this->authorize('update', $partido);

            $partido = $this->partidoService->update($id, $request->validated());

            return $this->successResponse($partido, 'Partido actualizado exitosamente');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Partido no encontrado');
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $partido = $this->partidoService->getById($id);
            $this->authorize('delete', $partido);

            $this->partidoService->delete($id);

            return $this->successResponse(null, 'Partido eliminado exitosamente');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Partido no encontrado');
        }
    }

    public function byTorneo(int $torneoId): JsonResponse
    {
        $this->authorize('viewAny', Partido::class);

        $partidos = $this->partidoService->getByTorneo($torneoId);

        return $this->successResponse($partidos, 'Partidos del torneo obtenidos exitosamente');
    }

    public function byFecha(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Partido::class);

        $fecha = $request->get('fecha');
        
        if (!$fecha) {
            return $this->errorResponse('El parámetro fecha es requerido', 400);
        }

        try {
            $fechaCarbon = Carbon::parse($fecha);
            $partidos = $this->partidoService->getByFecha($fechaCarbon);

            return $this->successResponse($partidos, 'Partidos de la fecha obtenidos exitosamente');
        } catch (\Exception $e) {
            return $this->errorResponse('Error al procesar la fecha: ' . $e->getMessage(), 400);
        }
    }

    public function byRangoFechas(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Partido::class);

        $fechaInicio = $request->get('fecha_inicio');
        $fechaFin = $request->get('fecha_fin');
        
        if (!$fechaInicio || !$fechaFin) {
            return $this->errorResponse('Los parámetros fecha_inicio y fecha_fin son requeridos', 400);
        }

        try {
            $fechaInicioCarbon = Carbon::parse($fechaInicio);
            $fechaFinCarbon = Carbon::parse($fechaFin);
            $partidos = $this->partidoService->getByRangoFechas($fechaInicioCarbon, $fechaFinCarbon);

            return $this->successResponse($partidos, 'Partidos del rango de fechas obtenidos exitosamente');
        } catch (\Exception $e) {
            return $this->errorResponse('Error al procesar las fechas: ' . $e->getMessage(), 400);
        }
    }
}

