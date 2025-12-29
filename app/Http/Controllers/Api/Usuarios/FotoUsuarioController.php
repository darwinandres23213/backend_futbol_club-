<?php

namespace App\Http\Controllers\Api\Usuarios;

use App\Http\Controllers\Controller;
use App\Http\Requests\Usuarios\StoreFotoUsuarioRequest;
use App\Http\Requests\Usuarios\UpdateFotoUsuarioRequest;
use App\Models\Usuario\FotoUsuario;
use App\Services\Usuarios\Contracts\FotoUsuarioServiceInterface;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FotoUsuarioController extends Controller
{
    use ApiResponse;

    public function __construct(
        private readonly FotoUsuarioServiceInterface $fotoUsuarioService
    ) {
    }

    public function index(): JsonResponse
    {
        $this->authorize('viewAny', FotoUsuario::class);

        $fotos = $this->fotoUsuarioService->getAll();

        return $this->successResponse($fotos, 'Fotos de usuario obtenidas exitosamente');
    }

    public function show(int $id): JsonResponse
    {
        try {
            $foto = $this->fotoUsuarioService->getById($id);
            $this->authorize('view', $foto);

            return $this->successResponse($foto, 'Foto de usuario obtenida exitosamente');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Foto de usuario no encontrada');
        }
    }

    public function store(StoreFotoUsuarioRequest $request): JsonResponse
    {
        try {
            $foto = $this->fotoUsuarioService->create($request->validated());

            return $this->successResponse($foto, 'Foto de usuario creada exitosamente', 201);
        } catch (\Exception $e) {
            return $this->errorResponse('Error al crear foto: ' . $e->getMessage(), 500);
        }
    }

    public function update(UpdateFotoUsuarioRequest $request, int $id): JsonResponse
    {
        try {
            $foto = $this->fotoUsuarioService->getById($id);
            $this->authorize('update', $foto);

            $foto = $this->fotoUsuarioService->update($id, $request->validated());

            return $this->successResponse($foto, 'Foto de usuario actualizada exitosamente');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Foto de usuario no encontrada');
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $foto = $this->fotoUsuarioService->getById($id);
            $this->authorize('delete', $foto);

            $this->fotoUsuarioService->delete($id);

            return $this->successResponse(null, 'Foto de usuario eliminada exitosamente');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Foto de usuario no encontrada');
        }
    }

    public function byUsuario(int $usuarioId): JsonResponse
    {
        $this->authorize('viewAny', FotoUsuario::class);

        $fotos = $this->fotoUsuarioService->getByUsuario($usuarioId);

        return $this->successResponse($fotos, 'Fotos del usuario obtenidas exitosamente');
    }

    public function principalByUsuario(int $usuarioId): JsonResponse
    {
        $this->authorize('viewAny', FotoUsuario::class);

        $foto = $this->fotoUsuarioService->getPrincipalByUsuario($usuarioId);

        if (!$foto) {
            return $this->notFoundResponse('Foto principal no encontrada');
        }

        return $this->successResponse($foto, 'Foto principal obtenida exitosamente');
    }

    public function marcarComoPrincipal(Request $request): JsonResponse
    {
        $id = $request->get('foto_id');
        $usuarioId = $request->get('usuario_id');
        
        if (!$id || !$usuarioId) {
            return $this->errorResponse('Los parámetros foto_id y usuario_id son requeridos', 400);
        }

        try {
            $foto = $this->fotoUsuarioService->getById($id);
            $this->authorize('update', $foto);

            $foto = $this->fotoUsuarioService->marcarComoPrincipal($id, $usuarioId);

            return $this->successResponse($foto, 'Foto marcada como principal exitosamente');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Foto de usuario no encontrada');
        }
    }
}

