<?php

namespace App\Http\Controllers\Api\Partidos;

use App\Http\Controllers\Controller;
use App\Http\Requests\Torneos\StoreDetallePartidoRequest;
use App\Http\Requests\Torneos\UpdateDetallePartidoRequest;
use App\Models\Partido\DetallePartido;
use App\Services\Partidos\Contracts\DetallePartidoServiceInterface;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DetallePartidoController extends Controller
{
    use ApiResponse;

    public function __construct(
        private readonly DetallePartidoServiceInterface $detallePartidoService
    ) {
    }

    public function index(): JsonResponse
    {
        $this->authorize('viewAny', DetallePartido::class);

        $detalles = $this->detallePartidoService->getAll();

        return $this->successResponse($detalles, 'Detalles de partidos obtenidos exitosamente');
    }

    public function show(int $id): JsonResponse
    {
        try {
            $detalle = $this->detallePartidoService->getById($id);
            $this->authorize('view', $detalle);

            return $this->successResponse($detalle, 'Detalle de partido obtenido exitosamente');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Detalle de partido no encontrado');
        }
    }

    public function store(StoreDetallePartidoRequest $request): JsonResponse
    {
        $this->authorize('create', DetallePartido::class);

        try {
            $detalle = $this->detallePartidoService->create($request->validated());

            return $this->successResponse($detalle, 'Detalle de partido creado exitosamente', 201);
        } catch (\Exception $e) {
            return $this->errorResponse('Error al crear detalle: ' . $e->getMessage(), 500);
        }
    }

    public function update(UpdateDetallePartidoRequest $request, int $id): JsonResponse
    {
        try {
            $detalle = $this->detallePartidoService->getById($id);
            $this->authorize('update', $detalle);

            $detalle = $this->detallePartidoService->update($id, $request->validated());

            return $this->successResponse($detalle, 'Detalle de partido actualizado exitosamente');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Detalle de partido no encontrado');
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $detalle = $this->detallePartidoService->getById($id);
            $this->authorize('delete', $detalle);

            $this->detallePartidoService->delete($id);

            return $this->successResponse(null, 'Detalle de partido eliminado exitosamente');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Detalle de partido no encontrado');
        }
    }

    public function byPartido(int $partidoId): JsonResponse
    {
        $this->authorize('viewAny', DetallePartido::class);

        $detalles = $this->detallePartidoService->getByPartido($partidoId);

        return $this->successResponse($detalles, 'Detalles del partido obtenidos exitosamente');
    }

    public function byEquipo(int $equipoId): JsonResponse
    {
        $this->authorize('viewAny', DetallePartido::class);

        $detalles = $this->detallePartidoService->getByEquipo($equipoId);

        return $this->successResponse($detalles, 'Detalles del equipo obtenidos exitosamente');
    }
}

