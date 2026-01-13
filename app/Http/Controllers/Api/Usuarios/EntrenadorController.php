<?php

namespace App\Http\Controllers\Api\Usuarios;

use App\Http\Controllers\Controller;
use App\Http\Requests\Usuarios\StoreEntrenadorRequest;
use App\Http\Requests\Usuarios\UpdateEntrenadorRequest;
use App\Services\Usuarios\Contracts\EntrenadorServiceInterface;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EntrenadorController extends Controller
{
    use ApiResponse;

    private const MSG_ENTRENADOR_NO_ENCONTRADO = 'Entrenador no encontrado';
    private const MSG_ENTRENADOR_NO_ENCONTRADO_USUARIO = 'Entrenador no encontrado para el usuario';
    private const MSG_ENTRENADORES_OBTENIDOS = 'Entrenadores obtenidos exitosamente';
    private const MSG_ENTRENADOR_OBTENIDO = 'Entrenador obtenido exitosamente';
    private const MSG_ENTRENADOR_CREADO = 'Entrenador creado exitosamente';
    private const MSG_ENTRENADOR_ACTUALIZADO = 'Entrenador actualizado exitosamente';
    private const MSG_ENTRENADOR_ELIMINADO = 'Entrenador eliminado exitosamente';
    private const MSG_ERROR_CREAR_ENTRENADOR = 'Error al crear entrenador: ';
    private const MSG_ERROR_LICENCIA_REQUERIDA = 'El parámetro licencia es requerido';

    public function __construct(
        private readonly EntrenadorServiceInterface $entrenadorService
    ) {
    }

    public function index(): JsonResponse
    {
        $entrenadores = $this->entrenadorService->getAll();

        return $this->successResponse($entrenadores, self::MSG_ENTRENADORES_OBTENIDOS);
    }

    public function show(int $id): JsonResponse
    {
        try {
            $entrenador = $this->entrenadorService->getById($id);

            return $this->successResponse($entrenador, self::MSG_ENTRENADOR_OBTENIDO);
        } catch (\Exception $e) {
            return $this->notFoundResponse(self::MSG_ENTRENADOR_NO_ENCONTRADO);
        }
    }

    public function store(StoreEntrenadorRequest $request): JsonResponse
    {
        try {
            $entrenador = $this->entrenadorService->create($request->validated());

            return $this->successResponse($entrenador, self::MSG_ENTRENADOR_CREADO, 201);
        } catch (\Exception $e) {
            return $this->errorResponse(self::MSG_ERROR_CREAR_ENTRENADOR . $e->getMessage(), 500);
        }
    }

    public function update(UpdateEntrenadorRequest $request, int $id): JsonResponse
    {
        try {
            $entrenador = $this->entrenadorService->update($id, $request->validated());

            return $this->successResponse($entrenador, self::MSG_ENTRENADOR_ACTUALIZADO);
        } catch (\Exception $e) {
            return $this->notFoundResponse(self::MSG_ENTRENADOR_NO_ENCONTRADO);
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $this->entrenadorService->delete($id);

            return $this->successResponse(null, self::MSG_ENTRENADOR_ELIMINADO);
        } catch (\Exception $e) {
            return $this->notFoundResponse(self::MSG_ENTRENADOR_NO_ENCONTRADO);
        }
    }

    public function byUsuario(int $usuarioId): JsonResponse
    {
        $entrenador = $this->entrenadorService->getByUsuario($usuarioId);

        if (!$entrenador) {
            return $this->notFoundResponse(self::MSG_ENTRENADOR_NO_ENCONTRADO_USUARIO);
        }

        return $this->successResponse($entrenador, self::MSG_ENTRENADOR_OBTENIDO);
    }

    public function byLicencia(Request $request): JsonResponse
    {
        $licencia = $request->get('licencia');
        
        if (!$licencia) {
            return $this->errorResponse(self::MSG_ERROR_LICENCIA_REQUERIDA, 400);
        }

        $entrenador = $this->entrenadorService->getByLicencia($licencia);

        if (!$entrenador) {
            return $this->notFoundResponse(self::MSG_ENTRENADOR_NO_ENCONTRADO);
        }

        return $this->successResponse($entrenador, self::MSG_ENTRENADOR_OBTENIDO);
    }
}

