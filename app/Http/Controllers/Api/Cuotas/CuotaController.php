<?php

namespace App\Http\Controllers\Api\Cuotas;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pagos\StoreCuotaRequest;
use App\Http\Requests\Pagos\UpdateCuotaRequest;
use App\Services\Cuotas\Contracts\CuotaServiceInterface;
use App\Traits\ApiResponse;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CuotaController extends Controller
{
    use ApiResponse;

    public function __construct(
        private readonly CuotaServiceInterface $cuotaService
    ) {
    }

    public function index(Request $request): JsonResponse
    {
        $perPage = $request->get('per_page');
        
        // Si no se especifica per_page, devolver todas las cuotas
        if ($perPage === null) {
            $cuotas = $this->cuotaService->getAll();
            return $this->successResponse($cuotas, 'Cuotas obtenidas exitosamente');
        }

        $cuotas = $this->cuotaService->getPaginated((int) $perPage);
        return $this->successResponse($cuotas, 'Cuotas obtenidas exitosamente');
    }

    public function show(int $id): JsonResponse
    {
        try {
            $cuota = $this->cuotaService->getById($id);

            return $this->successResponse($cuota, 'Cuota obtenida exitosamente');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Cuota no encontrada');
        }
    }

    public function store(StoreCuotaRequest $request): JsonResponse
    {
        try {
            $cuota = $this->cuotaService->create($request->validated());

            return $this->successResponse($cuota, 'Cuota creada exitosamente', 201);
        } catch (\Exception $e) {
            return $this->errorResponse('Error al crear cuota: ' . $e->getMessage(), 500);
        }
    }

    public function update(UpdateCuotaRequest $request, int $id): JsonResponse
    {
        try {
            $cuota = $this->cuotaService->update($id, $request->validated());

            return $this->successResponse($cuota, 'Cuota actualizada exitosamente');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Cuota no encontrada');
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $this->cuotaService->delete($id);

            return $this->successResponse(null, 'Cuota eliminada exitosamente');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Cuota no encontrada');
        }
    }

    public function byCategoria(int $categoriaId): JsonResponse
    {
        $cuotas = $this->cuotaService->getByCategoria($categoriaId);

        return $this->successResponse($cuotas, 'Cuotas de la categoría obtenidas exitosamente');
    }

    public function activaByCategoria(Request $request): JsonResponse
    {
        $categoriaId = $request->get('categoria_id');
        $fecha = $request->get('fecha');
        
        if (!$categoriaId) {
            return $this->errorResponse('El parámetro categoria_id es requerido', 400);
        }

        $fechaCarbon = $fecha ? Carbon::parse($fecha) : null;
        $cuota = $this->cuotaService->getActivaByCategoria($categoriaId, $fechaCarbon);

        if (!$cuota) {
            return $this->notFoundResponse('No se encontró cuota activa para la categoría');
        }

        return $this->successResponse($cuota, 'Cuota activa obtenida exitosamente');
    }
}

