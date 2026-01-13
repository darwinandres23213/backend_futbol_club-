<?php

namespace App\Http\Controllers\Api\Inventario;

use App\Http\Controllers\Controller;
use App\Services\Inventario\Contracts\InventarioItemServiceInterface;
use App\Traits\ApiResponse;
use App\Http\Requests\Inventario\StoreInventarioItemRequest;
use App\Http\Requests\Inventario\UpdateInventarioItemRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class InventarioItemController extends Controller
{
    use ApiResponse;

    public function __construct(
        private readonly InventarioItemServiceInterface $inventarioItemService
    ) {
    }

    public function index(Request $request): JsonResponse
    {
        $perPage = $request->get('per_page');
        
        if ($perPage === null) {
            // Si no se especifica per_page, devolver todos los items
            $items = $this->inventarioItemService->getAll(['categoriaInventario']);
            return $this->successResponse($items, 'Items de inventario obtenidos exitosamente');
        }

        $items = $this->inventarioItemService->getPaginated((int) $perPage);
        return $this->successResponse($items, 'Items de inventario obtenidos exitosamente');
    }

    public function show(int $id): JsonResponse
    {
        try {
            $item = $this->inventarioItemService->getById($id);

            return $this->successResponse($item, 'Item de inventario obtenido exitosamente');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Item de inventario no encontrado');
        }
    }

    public function store(StoreInventarioItemRequest $request): JsonResponse
    {
        try {
            $item = $this->inventarioItemService->create($request->validated());

            return $this->successResponse($item, 'Item de inventario creado exitosamente', 201);
        } catch (\Exception $e) {
            return $this->errorResponse('Error al crear item: ' . $e->getMessage(), 500);
        }
    }

    public function update(UpdateInventarioItemRequest $request, int $id): JsonResponse
    {
        try {
            $item = $this->inventarioItemService->update($id, $request->validated());

            return $this->successResponse($item, 'Item de inventario actualizado exitosamente');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Item de inventario no encontrado');
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $this->inventarioItemService->delete($id);

            return $this->successResponse(null, 'Item de inventario eliminado exitosamente');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Item de inventario no encontrado');
        }
    }

    public function byCategoria(int $categoriaId): JsonResponse
    {
        $items = $this->inventarioItemService->getByCategoria($categoriaId);

        return $this->successResponse($items, 'Items de la categoría obtenidos exitosamente');
    }

    public function byEstado(Request $request): JsonResponse
    {
        $estado = $request->get('estado');
        
        if (!$estado) {
            return $this->errorResponse('El parámetro estado es requerido', 400);
        }

        $items = $this->inventarioItemService->getByEstado($estado);

        return $this->successResponse($items, 'Items por estado obtenidos exitosamente');
    }

    public function stockBajo(Request $request): JsonResponse
    {
        $stockMinimo = $request->get('stock_minimo', 10);
        $items = $this->inventarioItemService->getStockBajo($stockMinimo);

        return $this->successResponse($items, 'Items con stock bajo obtenidos exitosamente');
    }

    public function updateStock(Request $request, int $id): JsonResponse
    {
        $cantidad = $request->get('cantidad');
        
        if ($cantidad === null) {
            return $this->errorResponse('El parámetro cantidad es requerido', 400);
        }

        try {
            $item = $this->inventarioItemService->updateStock($id, $cantidad);

            return $this->successResponse($item, 'Stock actualizado exitosamente');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Item de inventario no encontrado');
        }
    }
}

