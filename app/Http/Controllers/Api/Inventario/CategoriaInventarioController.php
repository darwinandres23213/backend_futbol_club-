<?php

namespace App\Http\Controllers\Api\Inventario;

use App\Http\Controllers\Controller;
use App\Services\Inventario\Contracts\CategoriaInventarioServiceInterface;
use App\Traits\ApiResponse;
use App\Http\Requests\Inventario\StoreCategoriaInventarioRequest;
use App\Http\Requests\Inventario\UpdateCategoriaInventarioRequest;
use Illuminate\Http\JsonResponse;

class CategoriaInventarioController extends Controller
{
    use ApiResponse;

    public function __construct(
        private readonly CategoriaInventarioServiceInterface $categoriaInventarioService
    ) {
    }

    public function index(): JsonResponse
    {
        $categorias = $this->categoriaInventarioService->getAll();

        return $this->successResponse($categorias, 'Categorías de inventario obtenidas exitosamente');
    }

    public function show(int $id): JsonResponse
    {
        try {
            $categoria = $this->categoriaInventarioService->getById($id);

            return $this->successResponse($categoria, 'Categoría de inventario obtenida exitosamente');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Categoría de inventario no encontrada');
        }
    }

    public function store(StoreCategoriaInventarioRequest $request): JsonResponse
    {
        try {
            $categoria = $this->categoriaInventarioService->create($request->validated());

            return $this->successResponse($categoria, 'Categoría de inventario creada exitosamente', 201);
        } catch (\Exception $e) {
            return $this->errorResponse('Error al crear categoría: ' . $e->getMessage(), 500);
        }
    }

    public function update(UpdateCategoriaInventarioRequest $request, int $id): JsonResponse
    {
        try {
            $categoria = $this->categoriaInventarioService->update($id, $request->validated());

            return $this->successResponse($categoria, 'Categoría de inventario actualizada exitosamente');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Categoría de inventario no encontrada');
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $this->categoriaInventarioService->delete($id);

            return $this->successResponse(null, 'Categoría de inventario eliminada exitosamente');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Categoría de inventario no encontrada');
        }
    }
}

