<?php

namespace App\Http\Controllers\Api\Jugadores;

use App\Http\Controllers\Controller;
use App\Http\Requests\Jugadores\StoreLesionRequest;
use App\Http\Requests\Jugadores\UpdateLesionRequest;
use App\Models\Jugador\Lesion;
use App\Services\Jugadores\Contracts\LesionServiceInterface;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LesionController extends Controller
{
    use ApiResponse;

    public function __construct(
        private readonly LesionServiceInterface $lesionService
    ) {
    }

    public function index(): JsonResponse
    {
        $this->authorize('viewAny', Lesion::class);

        $lesiones = $this->lesionService->getAll();

        return $this->successResponse($lesiones, 'Lesiones obtenidas exitosamente');
    }

    public function show(int $id): JsonResponse
    {
        try {
            $lesion = $this->lesionService->getById($id);
            $this->authorize('view', $lesion);

            return $this->successResponse($lesion, 'Lesión obtenida exitosamente');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Lesión no encontrada');
        }
    }

    public function store(StoreLesionRequest $request): JsonResponse
    {
        $this->authorize('create', Lesion::class);

        try {
            $lesion = $this->lesionService->create($request->validated());

            return $this->successResponse($lesion, 'Lesión creada exitosamente', 201);
        } catch (\Exception $e) {
            return $this->errorResponse('Error al crear lesión: ' . $e->getMessage(), 500);
        }
    }

    public function update(UpdateLesionRequest $request, int $id): JsonResponse
    {
        try {
            $lesion = $this->lesionService->getById($id);
            $this->authorize('update', $lesion);

            $lesion = $this->lesionService->update($id, $request->validated());

            return $this->successResponse($lesion, 'Lesión actualizada exitosamente');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Lesión no encontrada');
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $lesion = $this->lesionService->getById($id);
            $this->authorize('delete', $lesion);

            $this->lesionService->delete($id);

            return $this->successResponse(null, 'Lesión eliminada exitosamente');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Lesión no encontrada');
        }
    }

    public function byJugador(int $jugadorId): JsonResponse
    {
        $this->authorize('viewAny', Lesion::class);

        $lesiones = $this->lesionService->getByJugador($jugadorId);

        return $this->successResponse($lesiones, 'Lesiones del jugador obtenidas exitosamente');
    }

    public function activasByJugador(int $jugadorId): JsonResponse
    {
        $this->authorize('viewAny', Lesion::class);

        $lesiones = $this->lesionService->getActivasByJugador($jugadorId);

        return $this->successResponse($lesiones, 'Lesiones activas del jugador obtenidas exitosamente');
    }
}

