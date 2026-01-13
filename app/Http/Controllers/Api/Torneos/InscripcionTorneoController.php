<?php

namespace App\Http\Controllers\Api\Torneos;

use App\Http\Controllers\Controller;
use App\Http\Requests\Torneos\StoreInscripcionTorneoRequest;
use App\Http\Requests\Torneos\UpdateInscripcionTorneoRequest;
use App\Services\Torneos\Contracts\InscripcionTorneoServiceInterface;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class InscripcionTorneoController extends Controller
{
    use ApiResponse;

    public function __construct(
        private readonly InscripcionTorneoServiceInterface $inscripcionTorneoService
    ) {
    }

    public function index(): JsonResponse
    {
        $inscripciones = $this->inscripcionTorneoService->getAll();

        return $this->successResponse($inscripciones, 'Inscripciones obtenidas exitosamente');
    }

    public function show(int $id): JsonResponse
    {
        try {
            $inscripcion = $this->inscripcionTorneoService->getById($id);

            return $this->successResponse($inscripcion, 'Inscripción obtenida exitosamente');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Inscripción no encontrada');
        }
    }

    public function store(StoreInscripcionTorneoRequest $request): JsonResponse
    {
        try {
            $inscripcion = $this->inscripcionTorneoService->create($request->validated());

            return $this->successResponse($inscripcion, 'Inscripción creada exitosamente', 201);
        } catch (\Exception $e) {
            return $this->errorResponse('Error al crear inscripción: ' . $e->getMessage(), 500);
        }
    }

    public function update(UpdateInscripcionTorneoRequest $request, int $id): JsonResponse
    {
        try {
            $inscripcion = $this->inscripcionTorneoService->update($id, $request->validated());

            return $this->successResponse($inscripcion, 'Inscripción actualizada exitosamente');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Inscripción no encontrada');
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $this->inscripcionTorneoService->delete($id);

            return $this->successResponse(null, 'Inscripción eliminada exitosamente');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Inscripción no encontrada');
        }
    }

    public function byTorneo(int $torneoId): JsonResponse
    {
        $inscripciones = $this->inscripcionTorneoService->getByTorneo($torneoId);

        return $this->successResponse($inscripciones, 'Inscripciones del torneo obtenidas exitosamente');
    }

    public function byEquipo(int $equipoId): JsonResponse
    {
        $inscripciones = $this->inscripcionTorneoService->getByEquipo($equipoId);

        return $this->successResponse($inscripciones, 'Inscripciones del equipo obtenidas exitosamente');
    }

    public function byTorneoEquipo(Request $request): JsonResponse
    {
        $torneoId = $request->get('torneo_id');
        $equipoId = $request->get('equipo_id');
        
        if (!$torneoId || !$equipoId) {
            return $this->errorResponse('Los parámetros torneo_id y equipo_id son requeridos', 400);
        }

        $inscripcion = $this->inscripcionTorneoService->getByTorneoEquipo($torneoId, $equipoId);

        if (!$inscripcion) {
            return $this->notFoundResponse('Inscripción no encontrada');
        }

        return $this->successResponse($inscripcion, 'Inscripción obtenida exitosamente');
    }
}

