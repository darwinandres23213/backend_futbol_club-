<?php

namespace App\Http\Controllers\Api\Categorias;

use App\Http\Controllers\Controller;
use App\Http\Requests\Torneos\StoreCategoriaRequest;
use App\Http\Requests\Torneos\UpdateCategoriaRequest;
use App\Services\Categorias\Contracts\CategoriaServiceInterface;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    use ApiResponse;

    public function __construct(
        private readonly CategoriaServiceInterface $categoriaService
    ) {
    }

    public function index(Request $request): JsonResponse
    {
        $perPage = $request->get('per_page', 15);
        $categorias = $this->categoriaService->getPaginated($perPage);

        return $this->successResponse($categorias, 'Categorías obtenidas exitosamente');
    }

    public function show(int $id): JsonResponse
    {
        try {
            $categoria = $this->categoriaService->getById($id);

            return $this->successResponse($categoria, 'Categoría obtenida exitosamente');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Categoría no encontrada');
        }
    }

    public function store(StoreCategoriaRequest $request): JsonResponse
    {
        try {
            $categoria = $this->categoriaService->create($request->validated());

            return $this->successResponse($categoria, 'Categoría creada exitosamente', 201);
        } catch (\Exception $e) {
            return $this->errorResponse('Error al crear categoría: ' . $e->getMessage(), 500);
        }
    }

    public function update(UpdateCategoriaRequest $request, int $id): JsonResponse
    {
        try {
            $categoria = $this->categoriaService->update($id, $request->validated());

            return $this->successResponse($categoria, 'Categoría actualizada exitosamente');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Categoría no encontrada');
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $this->categoriaService->delete($id);

            return $this->successResponse(null, 'Categoría eliminada exitosamente');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Categoría no encontrada');
        }
    }

    public function byEdad(Request $request): JsonResponse
    {
        $edad = $request->get('edad');
        
        if (!$edad) {
            return $this->errorResponse('El parámetro edad es requerido', 400);
        }

        try {
            $categoria = $this->categoriaService->getByEdad($edad);

            if (!$categoria) {
                return $this->notFoundResponse('No se encontró categoría para la edad especificada');
            }

            return $this->successResponse($categoria, 'Categoría obtenida exitosamente');
        } catch (\Exception $e) {
            return $this->errorResponse('Error al obtener categoría: ' . $e->getMessage(), 500);
        }
    }
}

