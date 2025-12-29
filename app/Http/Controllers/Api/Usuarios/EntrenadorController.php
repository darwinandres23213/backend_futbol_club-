<?php

namespace App\Http\Controllers\Api\Usuarios;

use App\Http\Controllers\Controller;
use App\Services\Usuarios\Contracts\EntrenadorServiceInterface;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EntrenadorController extends Controller
{
    use ApiResponse;

    public function __construct(
        private readonly EntrenadorServiceInterface $entrenadorService
    ) {
    }

    public function index(): JsonResponse
    {
        $entrenadores = $this->entrenadorService->getAll();

        return $this->successResponse($entrenadores, 'Entrenadores obtenidos exitosamente');
    }

    public function show(int $id): JsonResponse
    {
        try {
            $entrenador = $this->entrenadorService->getById($id);

            return $this->successResponse($entrenador, 'Entrenador obtenido exitosamente');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Entrenador no encontrado');
        }
    }

    public function store(Request $request): JsonResponse
    {
        try {
            $entrenador = $this->entrenadorService->create($request->all());

            return $this->successResponse($entrenador, 'Entrenador creado exitosamente', 201);
        } catch (\Exception $e) {
            return $this->errorResponse('Error al crear entrenador: ' . $e->getMessage(), 500);
        }
    }

    public function update(Request $request, int $id): JsonResponse
    {
        try {
            $entrenador = $this->entrenadorService->update($id, $request->all());

            return $this->successResponse($entrenador, 'Entrenador actualizado exitosamente');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Entrenador no encontrado');
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $this->entrenadorService->delete($id);

            return $this->successResponse(null, 'Entrenador eliminado exitosamente');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Entrenador no encontrado');
        }
    }

    public function byUsuario(int $usuarioId): JsonResponse
    {
        $entrenador = $this->entrenadorService->getByUsuario($usuarioId);

        if (!$entrenador) {
            return $this->notFoundResponse('Entrenador no encontrado para el usuario');
        }

        return $this->successResponse($entrenador, 'Entrenador obtenido exitosamente');
    }

    public function byLicencia(Request $request): JsonResponse
    {
        $licencia = $request->get('licencia');
        
        if (!$licencia) {
            return $this->errorResponse('El parámetro licencia es requerido', 400);
        }

        $entrenador = $this->entrenadorService->getByLicencia($licencia);

        if (!$entrenador) {
            return $this->notFoundResponse('Entrenador no encontrado');
        }

        return $this->successResponse($entrenador, 'Entrenador obtenido exitosamente');
    }
}

