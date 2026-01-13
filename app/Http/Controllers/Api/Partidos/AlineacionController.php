<?php

namespace App\Http\Controllers\Api\Partidos;

use App\Http\Controllers\Controller;
use App\Http\Requests\Torneos\StoreAlineacionRequest;
use App\Http\Requests\Torneos\UpdateAlineacionRequest;
use App\Models\Partido\Alineacion;
use App\Services\Partidos\Contracts\AlineacionServiceInterface;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AlineacionController extends Controller
{
    use ApiResponse;

    public function __construct(
        private readonly AlineacionServiceInterface $alineacionService
    ) {
    }

    public function index(): JsonResponse
    {
        $this->authorize('viewAny', Alineacion::class);

        $alineaciones = $this->alineacionService->getAll();

        return $this->successResponse($alineaciones, 'Alineaciones obtenidas exitosamente');
    }

    public function show(int $id): JsonResponse
    {
        try {
            $alineacion = $this->alineacionService->getById($id);
            $this->authorize('view', $alineacion);

            return $this->successResponse($alineacion, 'Alineación obtenida exitosamente');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Alineación no encontrada');
        }
    }

    public function store(StoreAlineacionRequest $request): JsonResponse
    {
        $this->authorize('create', Alineacion::class);

        try {
            $alineacion = $this->alineacionService->create($request->validated());

            return $this->successResponse($alineacion, 'Alineación creada exitosamente', 201);
        } catch (\Exception $e) {
            return $this->errorResponse('Error al crear alineación: ' . $e->getMessage(), 500);
        }
    }

    public function update(UpdateAlineacionRequest $request, int $id): JsonResponse
    {
        try {
            $alineacion = $this->alineacionService->getById($id);
            $this->authorize('update', $alineacion);

            $alineacion = $this->alineacionService->update($id, $request->validated());

            return $this->successResponse($alineacion, 'Alineación actualizada exitosamente');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Alineación no encontrada');
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $alineacion = $this->alineacionService->getById($id);
            $this->authorize('delete', $alineacion);

            $this->alineacionService->delete($id);

            return $this->successResponse(null, 'Alineación eliminada exitosamente');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Alineación no encontrada');
        }
    }

    public function byPartido(int $partidoId): JsonResponse
    {
        $this->authorize('viewAny', Alineacion::class);

        $alineaciones = $this->alineacionService->getByPartido($partidoId);

        return $this->successResponse($alineaciones, 'Alineaciones del partido obtenidas exitosamente');
    }

    public function byJugador(int $jugadorId): JsonResponse
    {
        $this->authorize('viewAny', Alineacion::class);

        $alineaciones = $this->alineacionService->getByJugador($jugadorId);

        return $this->successResponse($alineaciones, 'Alineaciones del jugador obtenidas exitosamente');
    }
}

