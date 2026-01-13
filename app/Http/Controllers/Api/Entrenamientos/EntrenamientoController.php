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

    private const MSG_ENTRENAMIENTO_NO_ENCONTRADO = 'Entrenamiento no encontrado';
    private const MSG_ENTRENAMIENTOS_OBTENIDOS = 'Entrenamientos obtenidos exitosamente';
    private const MSG_ENTRENAMIENTO_OBTENIDO = 'Entrenamiento obtenido exitosamente';
    private const MSG_ENTRENAMIENTO_CREADO = 'Entrenamiento creado exitosamente';
    private const MSG_ENTRENAMIENTO_ACTUALIZADO = 'Entrenamiento actualizado exitosamente';
    private const MSG_ENTRENAMIENTO_ELIMINADO = 'Entrenamiento eliminado exitosamente';
    private const MSG_ENTRENAMIENTOS_EQUIPO = 'Entrenamientos del equipo obtenidos exitosamente';
    private const MSG_ENTRENAMIENTOS_ENTRENADOR = 'Entrenamientos del entrenador obtenidos exitosamente';
    private const MSG_ENTRENAMIENTOS_CANCHA = 'Entrenamientos de la cancha obtenidos exitosamente';
    private const MSG_ENTRENAMIENTOS_FECHA = 'Entrenamientos de la fecha obtenidos exitosamente';
    private const MSG_ENTRENAMIENTOS_RANGO = 'Entrenamientos del rango de fechas obtenidos exitosamente';
    private const MSG_ERROR_CREAR_ENTRENAMIENTO = 'Error al crear entrenamiento: ';

    public function __construct(
        private readonly EntrenamientoServiceInterface $entrenamientoService
    ) {
    }

    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Entrenamiento::class);

        $perPage = $request->get('per_page');
        
        if ($perPage === null) {
            $entrenamientos = $this->entrenamientoService->getAll(['equipo', 'entrenador.usuario', 'cancha']);
            return $this->successResponse($entrenamientos, self::MSG_ENTRENAMIENTOS_OBTENIDOS);
        }

        $entrenamientos = $this->entrenamientoService->getPaginated((int) $perPage);
        return $this->successResponse($entrenamientos, self::MSG_ENTRENAMIENTOS_OBTENIDOS);
    }

    public function show(int $id): JsonResponse
    {
        try {
            $entrenamiento = $this->entrenamientoService->getById($id);
            $this->authorize('view', $entrenamiento);

            return $this->successResponse($entrenamiento, self::MSG_ENTRENAMIENTO_OBTENIDO);
        } catch (\Exception $e) {
            return $this->notFoundResponse(self::MSG_ENTRENAMIENTO_NO_ENCONTRADO);
        }
    }

    public function store(StoreEntrenamientoRequest $request): JsonResponse
    {
        $this->authorize('create', Entrenamiento::class);

        try {
            $entrenamiento = $this->entrenamientoService->create($request->validated());

            return $this->successResponse($entrenamiento, self::MSG_ENTRENAMIENTO_CREADO, 201);
        } catch (\Exception $e) {
            return $this->errorResponse(self::MSG_ERROR_CREAR_ENTRENAMIENTO . $e->getMessage(), 500);
        }
    }

    public function update(UpdateEntrenamientoRequest $request, int $id): JsonResponse
    {
        try {
            $entrenamiento = $this->entrenamientoService->getById($id);
            $this->authorize('update', $entrenamiento);

            $entrenamiento = $this->entrenamientoService->update($id, $request->validated());

            return $this->successResponse($entrenamiento, self::MSG_ENTRENAMIENTO_ACTUALIZADO);
        } catch (\Exception $e) {
            return $this->notFoundResponse(self::MSG_ENTRENAMIENTO_NO_ENCONTRADO);
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $entrenamiento = $this->entrenamientoService->getById($id);
            $this->authorize('delete', $entrenamiento);

            $this->entrenamientoService->delete($id);

            return $this->successResponse(null, self::MSG_ENTRENAMIENTO_ELIMINADO);
        } catch (\Exception $e) {
            return $this->notFoundResponse(self::MSG_ENTRENAMIENTO_NO_ENCONTRADO);
        }
    }

    public function byEquipo(int $equipoId): JsonResponse
    {
        $this->authorize('viewAny', Entrenamiento::class);

        $entrenamientos = $this->entrenamientoService->getByEquipo($equipoId);

        return $this->successResponse($entrenamientos, self::MSG_ENTRENAMIENTOS_EQUIPO);
    }

    public function byEntrenador(int $entrenadorId): JsonResponse
    {
        $this->authorize('viewAny', Entrenamiento::class);

        $entrenamientos = $this->entrenamientoService->getByEntrenador($entrenadorId);

        return $this->successResponse($entrenamientos, self::MSG_ENTRENAMIENTOS_ENTRENADOR);
    }

    public function byCancha(int $canchaId): JsonResponse
    {
        $this->authorize('viewAny', Entrenamiento::class);

        $entrenamientos = $this->entrenamientoService->getByCancha($canchaId);

        return $this->successResponse($entrenamientos, self::MSG_ENTRENAMIENTOS_CANCHA);
    }

    public function byFecha(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Entrenamiento::class);

        $fecha = $request->get('fecha');
        $entrenamientos = $this->entrenamientoService->getByFecha($fecha);

        return $this->successResponse($entrenamientos, self::MSG_ENTRENAMIENTOS_FECHA);
    }

    public function byRangoFechas(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Entrenamiento::class);

        $fechaInicio = $request->get('fecha_inicio');
        $fechaFin = $request->get('fecha_fin');
        $entrenamientos = $this->entrenamientoService->getByRangoFechas($fechaInicio, $fechaFin);

        return $this->successResponse($entrenamientos, self::MSG_ENTRENAMIENTOS_RANGO);
    }
}

