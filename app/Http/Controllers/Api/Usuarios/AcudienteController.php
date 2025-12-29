<?php

namespace App\Http\Controllers\Api\Usuarios;

use App\Http\Controllers\Controller;
use App\Services\Usuarios\Contracts\AcudienteServiceInterface;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AcudienteController extends Controller
{
    use ApiResponse;

    public function __construct(
        private readonly AcudienteServiceInterface $acudienteService
    ) {
    }

    public function index(): JsonResponse
    {
        $acudientes = $this->acudienteService->getAll(['usuario']);

        return $this->successResponse($acudientes, 'Acudientes obtenidos exitosamente');
    }

    public function show(int $id): JsonResponse
    {
        try {
            $acudiente = $this->acudienteService->getById($id, ['usuario']);

            return $this->successResponse($acudiente, 'Acudiente obtenido exitosamente');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Acudiente no encontrado');
        }
    }

    public function store(Request $request): JsonResponse
    {
        try {
            $acudiente = $this->acudienteService->create($request->all());

            return $this->successResponse($acudiente, 'Acudiente creado exitosamente', 201);
        } catch (\Exception $e) {
            return $this->errorResponse('Error al crear acudiente: ' . $e->getMessage(), 500);
        }
    }

    public function update(Request $request, int $id): JsonResponse
    {
        try {
            $acudiente = $this->acudienteService->update($id, $request->all());

            return $this->successResponse($acudiente, 'Acudiente actualizado exitosamente');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Acudiente no encontrado');
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $this->acudienteService->delete($id);

            return $this->successResponse(null, 'Acudiente eliminado exitosamente');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Acudiente no encontrado');
        }
    }

    public function byUsuario(int $usuarioId): JsonResponse
    {
        $acudiente = $this->acudienteService->getByUsuario($usuarioId);

        if (!$acudiente) {
            return $this->notFoundResponse('Acudiente no encontrado para el usuario');
        }

        return $this->successResponse($acudiente, 'Acudiente obtenido exitosamente');
    }
}

