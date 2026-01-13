<?php

namespace App\Http\Controllers\Api\Equipos;

use App\Http\Controllers\Controller;
use App\Models\Equipo\Equipo;
use App\Services\Equipos\Contracts\EquipoServiceInterface;
use App\Traits\ApiResponse;
use App\Http\Requests\Equipos\StoreEquipoRequest;
use App\Http\Requests\Equipos\UpdateEquipoRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EquipoController extends Controller
{
    use ApiResponse;

    private const MSG_EQUIPO_NO_ENCONTRADO = 'Equipo no encontrado';
    private const MSG_EQUIPOS_OBTENIDOS = 'Equipos obtenidos exitosamente';
    private const MSG_EQUIPO_OBTENIDO = 'Equipo obtenido exitosamente';
    private const MSG_EQUIPO_CREADO = 'Equipo creado exitosamente';
    private const MSG_EQUIPO_ACTUALIZADO = 'Equipo actualizado exitosamente';
    private const MSG_EQUIPO_ELIMINADO = 'Equipo eliminado exitosamente';
    private const MSG_EQUIPOS_CATEGORIA = 'Equipos de la categoría obtenidos exitosamente';
    private const MSG_EQUIPOS_ENTRENADOR = 'Equipos del entrenador obtenidos exitosamente';

    public function __construct(
        private readonly EquipoServiceInterface $equipoService
    ) {
    }

    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Equipo::class);

        $perPage = $request->get('per_page');
        
        if ($perPage === null) {
            $equipos = $this->equipoService->getAll(['categoria', 'entrenador.usuario']);
            return $this->successResponse($equipos, self::MSG_EQUIPOS_OBTENIDOS);
        }

        $equipos = $this->equipoService->getPaginated((int) $perPage);
        return $this->successResponse($equipos, self::MSG_EQUIPOS_OBTENIDOS);
    }

    public function show(int $id): JsonResponse
    {
        try {
            $equipo = $this->equipoService->getById($id);
            $this->authorize('view', $equipo);

            return $this->successResponse($equipo, self::MSG_EQUIPO_OBTENIDO);
        } catch (\Exception $e) {
            return $this->notFoundResponse(self::MSG_EQUIPO_NO_ENCONTRADO);
        }
    }

    public function store(StoreEquipoRequest $request): JsonResponse
    {
        $this->authorize('create', Equipo::class);

        try {
            $equipo = $this->equipoService->create($request->validated());

            return $this->successResponse($equipo, self::MSG_EQUIPO_CREADO, 201);
        } catch (\Exception $e) {
            return $this->errorResponse('Error al crear equipo: ' . $e->getMessage(), 500);
        }
    }

    public function update(UpdateEquipoRequest $request, int $id): JsonResponse
    {
        try {
            $equipo = $this->equipoService->getById($id);
            $this->authorize('update', $equipo);

            $equipo = $this->equipoService->update($id, $request->validated());

            return $this->successResponse($equipo, self::MSG_EQUIPO_ACTUALIZADO);
        } catch (\Exception $e) {
            return $this->notFoundResponse(self::MSG_EQUIPO_NO_ENCONTRADO);
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $equipo = $this->equipoService->getById($id);
            $this->authorize('delete', $equipo);

            $this->equipoService->delete($id);

            return $this->successResponse(null, self::MSG_EQUIPO_ELIMINADO);
        } catch (\Exception $e) {
            return $this->notFoundResponse(self::MSG_EQUIPO_NO_ENCONTRADO);
        }
    }

    public function byCategoria(int $categoriaId): JsonResponse
    {
        $this->authorize('viewAny', Equipo::class);

        $equipos = $this->equipoService->getByCategoria($categoriaId);

        return $this->successResponse($equipos, self::MSG_EQUIPOS_CATEGORIA);
    }

    public function byEntrenador(int $entrenadorId): JsonResponse
    {
        $this->authorize('viewAny', Equipo::class);

        $equipos = $this->equipoService->getByEntrenador($entrenadorId);

        return $this->successResponse($equipos, self::MSG_EQUIPOS_ENTRENADOR);
    }
}
