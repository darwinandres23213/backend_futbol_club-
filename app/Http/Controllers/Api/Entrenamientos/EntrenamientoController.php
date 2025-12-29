<?php

namespace App\Http\Controllers\Api\Entrenamientos;

use App\Http\Controllers\Controller;
use App\Models\Entrenamiento\Entrenamiento;
use App\Services\Entrenamientos\Contracts\EntrenamientoServiceInterface;
use App\Traits\ApiResponse;
use App\Http\Requests\Entrenamientos\StoreEntrenamientoRequest;
use App\Http\Requests\Entrenamientos\UpdateEntrenamientoRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EntrenamientoController extends Controller
{
    use ApiResponse;

    public function __construct(
        private readonly EntrenamientoServiceInterface $entrenamientoService
    ) {
    }

    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Entrenamiento::class);

        $perPage = $request->get('per_page', 15);
        $entrenamientos = $this->entrenamientoService->getPaginated($perPage);

        return $this->successResponse($entrenamientos, 'Entrenamientos obtenidos exitosamente');
    }

    public function show(int $id): JsonResponse
    {
        try {
            $entrenamiento = $this->entrenamientoService->getById($id);
            $this->authorize('view', $entrenamiento);

            return $this->successResponse($entrenamiento, 'Entrenamiento obtenido exitosamente');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Entrenamiento no encontrado');
        }
    }

    public function store(StoreEntrenamientoRequest $request): JsonResponse
    {
        $this->authorize('create', Entrenamiento::class);

        try {
            $entrenamiento = $this->entrenamientoService->create($request->validated());

            return $this->successResponse($entrenamiento, 'Entrenamiento creado exitosamente', 201);
        } catch (\Exception $e) {
            return $this->errorResponse('Error al crear entrenamiento: ' . $e->getMessage(), 500);
        }
    }

    public function update(UpdateEntrenamientoRequest $request, int $id): JsonResponse
    {
        try {
            $entrenamiento = $this->entrenamientoService->getById($id);
            $this->authorize('update', $entrenamiento);

            $entrenamiento = $this->entrenamientoService->update($id, $request->validated());

            return $this->successResponse($entrenamiento, 'Entrenamiento actualizado exitosamente');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Entrenamiento no encontrado');
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $entrenamiento = $this->entrenamientoService->getById($id);
            $this->authorize('delete', $entrenamiento);

            $this->entrenamientoService->delete($id);

            return $this->successResponse(null, 'Entrenamiento eliminado exitosamente');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Entrenamiento no encontrado');
        }
    }

    public function byEquipo(int $equipoId): JsonResponse
    {
        $this->authorize('viewAny', Entrenamiento::class);

        $entrenamientos = $this->entrenamientoService->getByEquipo($equipoId);

        return $this->successResponse($entrenamientos, 'Entrenamientos del equipo obtenidos exitosamente');
    }

    public function byEntrenador(int $entrenadorId): JsonResponse
    {
        $this->authorize('viewAny', Entrenamiento::class);

        $entrenamientos = $this->entrenamientoService->getByEntrenador($entrenadorId);

        return $this->successResponse($entrenamientos, 'Entrenamientos del entrenador obtenidos exitosamente');
    }

    public function byCancha(int $canchaId): JsonResponse
    {
        $this->authorize('viewAny', Entrenamiento::class);

        $entrenamientos = $this->entrenamientoService->getByCancha($canchaId);

        return $this->successResponse($entrenamientos, 'Entrenamientos de la cancha obtenidos exitosamente');
    }

    public function byFecha(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Entrenamiento::class);

        $fecha = $request->get('fecha');
        $entrenamientos = $this->entrenamientoService->getByFecha($fecha);

        return $this->successResponse($entrenamientos, 'Entrenamientos de la fecha obtenidos exitosamente');
    }

    public function byRangoFechas(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Entrenamiento::class);

        $fechaInicio = $request->get('fecha_inicio');
        $fechaFin = $request->get('fecha_fin');
        $entrenamientos = $this->entrenamientoService->getByRangoFechas($fechaInicio, $fechaFin);

        return $this->successResponse($entrenamientos, 'Entrenamientos del rango de fechas obtenidos exitosamente');
    }
}

