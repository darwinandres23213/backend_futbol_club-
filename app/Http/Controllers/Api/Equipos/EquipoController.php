<?php

namespace App\Http\Controllers\Api\Equipos;

use App\Http\Controllers\Controller;
use App\Models\Equipo\Equipo;
use App\Services\Equipos\Contracts\EquipoServiceInterface;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EquipoController extends Controller
{
    use ApiResponse;

    public function __construct(
        private readonly EquipoServiceInterface $equipoService
    ) {
    }

    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Equipo::class);

        $perPage = $request->get('per_page', 15);
        $equipos = $this->equipoService->getPaginated($perPage);

        return $this->successResponse($equipos, 'Equipos obtenidos exitosamente');
    }

    public function show(int $id): JsonResponse
    {
        try {
            $equipo = $this->equipoService->getById($id);
            $this->authorize('view', $equipo);

            return $this->successResponse($equipo, 'Equipo obtenido exitosamente');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Equipo no encontrado');
        }
    }

    public function store(Request $request): JsonResponse
    {
        $this->authorize('create', Equipo::class);

        try {
            $equipo = $this->equipoService->create($request->all());

            return $this->successResponse($equipo, 'Equipo creado exitosamente', 201);
        } catch (\Exception $e) {
            return $this->errorResponse('Error al crear equipo: ' . $e->getMessage(), 500);
        }
    }

    public function update(Request $request, int $id): JsonResponse
    {
        try {
            $equipo = $this->equipoService->getById($id);
            $this->authorize('update', $equipo);

            $equipo = $this->equipoService->update($id, $request->all());

            return $this->successResponse($equipo, 'Equipo actualizado exitosamente');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Equipo no encontrado');
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $equipo = $this->equipoService->getById($id);
            $this->authorize('delete', $equipo);

            $this->equipoService->delete($id);

            return $this->successResponse(null, 'Equipo eliminado exitosamente');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Equipo no encontrado');
        }
    }

    public function byCategoria(int $categoriaId): JsonResponse
    {
        $this->authorize('viewAny', Equipo::class);

        $equipos = $this->equipoService->getByCategoria($categoriaId);

        return $this->successResponse($equipos, 'Equipos de la categoría obtenidos exitosamente');
    }

    public function byEntrenador(int $entrenadorId): JsonResponse
    {
        $this->authorize('viewAny', Equipo::class);

        $equipos = $this->equipoService->getByEntrenador($entrenadorId);

        return $this->successResponse($equipos, 'Equipos del entrenador obtenidos exitosamente');
    }
}

