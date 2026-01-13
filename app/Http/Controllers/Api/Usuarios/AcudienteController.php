<?php

namespace App\Http\Controllers\Api\Usuarios;

use App\Http\Controllers\Controller;
use App\Http\Requests\Usuarios\StoreAcudienteRequest;
use App\Http\Requests\Usuarios\UpdateAcudienteRequest;
use App\Services\Usuarios\Contracts\AcudienteServiceInterface;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AcudienteController extends Controller
{
    use ApiResponse;

    private const MSG_ACUDIENTE_NO_ENCONTRADO = 'Acudiente no encontrado';
    private const MSG_ACUDIENTE_NO_ENCONTRADO_USUARIO = 'Acudiente no encontrado para el usuario';
    private const MSG_ACUDIENTES_OBTENIDOS = 'Acudientes obtenidos exitosamente';
    private const MSG_ACUDIENTE_OBTENIDO = 'Acudiente obtenido exitosamente';
    private const MSG_ACUDIENTE_CREADO = 'Acudiente creado exitosamente';
    private const MSG_ACUDIENTE_ACTUALIZADO = 'Acudiente actualizado exitosamente';
    private const MSG_ACUDIENTE_ELIMINADO = 'Acudiente eliminado exitosamente';
    private const MSG_ERROR_CREAR_ACUDIENTE = 'Error al crear acudiente: ';

    public function __construct(
        private readonly AcudienteServiceInterface $acudienteService
    ) {
    }

    public function index(): JsonResponse
    {
        $acudientes = $this->acudienteService->getAll(['usuario']);

        return $this->successResponse($acudientes, self::MSG_ACUDIENTES_OBTENIDOS);
    }

    public function show(int $id): JsonResponse
    {
        try {
            $acudiente = $this->acudienteService->getById($id, ['usuario']);

            return $this->successResponse($acudiente, self::MSG_ACUDIENTE_OBTENIDO);
        } catch (\Exception $e) {
            return $this->notFoundResponse(self::MSG_ACUDIENTE_NO_ENCONTRADO);
        }
    }

    public function store(StoreAcudienteRequest $request): JsonResponse
    {
        try {
            $acudiente = $this->acudienteService->create($request->validated());

            return $this->successResponse($acudiente, self::MSG_ACUDIENTE_CREADO, 201);
        } catch (\Exception $e) {
            return $this->errorResponse(self::MSG_ERROR_CREAR_ACUDIENTE . $e->getMessage(), 500);
        }
    }

    public function update(UpdateAcudienteRequest $request, int $id): JsonResponse
    {
        try {
            $acudiente = $this->acudienteService->update($id, $request->validated());

            return $this->successResponse($acudiente, self::MSG_ACUDIENTE_ACTUALIZADO);
        } catch (\Exception $e) {
            return $this->notFoundResponse(self::MSG_ACUDIENTE_NO_ENCONTRADO);
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $this->acudienteService->delete($id);

            return $this->successResponse(null, self::MSG_ACUDIENTE_ELIMINADO);
        } catch (\Exception $e) {
            return $this->notFoundResponse(self::MSG_ACUDIENTE_NO_ENCONTRADO);
        }
    }

    public function byUsuario(int $usuarioId): JsonResponse
    {
        $acudiente = $this->acudienteService->getByUsuario($usuarioId);

        if (!$acudiente) {
            return $this->notFoundResponse(self::MSG_ACUDIENTE_NO_ENCONTRADO_USUARIO);
        }

        return $this->successResponse($acudiente, self::MSG_ACUDIENTE_OBTENIDO);
    }
}

