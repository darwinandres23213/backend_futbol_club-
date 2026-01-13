<?php

namespace App\Http\Controllers\Api\Notificaciones;

use App\Http\Controllers\Controller;
use App\Http\Requests\Notificaciones\StoreNotificacionRequest;
use App\Http\Requests\Notificaciones\UpdateNotificacionRequest;
use App\Models\Notificacion\Notificacion;
use App\Services\Notificaciones\Contracts\NotificacionServiceInterface;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotificacionController extends Controller
{
    use ApiResponse;

    public function __construct(
        private readonly NotificacionServiceInterface $notificacionService
    ) {
    }

    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Notificacion::class);

        $perPage = $request->get('per_page', 15);
        $notificaciones = $this->notificacionService->getPaginated($perPage);

        return $this->successResponse($notificaciones, 'Notificaciones obtenidas exitosamente');
    }

    public function show(int $id): JsonResponse
    {
        try {
            $notificacion = $this->notificacionService->getById($id);
            $this->authorize('view', $notificacion);

            return $this->successResponse($notificacion, 'Notificación obtenida exitosamente');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Notificación no encontrada');
        }
    }

    public function store(StoreNotificacionRequest $request): JsonResponse
    {
        $this->authorize('create', Notificacion::class);

        try {
            $notificacion = $this->notificacionService->create($request->validated());

            return $this->successResponse($notificacion, 'Notificación creada exitosamente', 201);
        } catch (\Exception $e) {
            return $this->errorResponse('Error al crear notificación: ' . $e->getMessage(), 500);
        }
    }

    public function update(UpdateNotificacionRequest $request, int $id): JsonResponse
    {
        try {
            $notificacion = $this->notificacionService->getById($id);
            $this->authorize('update', $notificacion);

            $notificacion = $this->notificacionService->update($id, $request->validated());

            return $this->successResponse($notificacion, 'Notificación actualizada exitosamente');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Notificación no encontrada');
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $notificacion = $this->notificacionService->getById($id);
            $this->authorize('delete', $notificacion);

            $this->notificacionService->delete($id);

            return $this->successResponse(null, 'Notificación eliminada exitosamente');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Notificación no encontrada');
        }
    }

    public function byUsuario(int $usuarioId): JsonResponse
    {
        $this->authorize('viewAny', Notificacion::class);

        $notificaciones = $this->notificacionService->getByUsuario($usuarioId);

        return $this->successResponse($notificaciones, 'Notificaciones del usuario obtenidas exitosamente');
    }

    public function noLeidas(int $usuarioId): JsonResponse
    {
        $this->authorize('viewAny', Notificacion::class);

        $notificaciones = $this->notificacionService->getNoLeidasByUsuario($usuarioId);

        return $this->successResponse($notificaciones, 'Notificaciones no leídas obtenidas exitosamente');
    }

    public function marcarComoLeida(int $id): JsonResponse
    {
        try {
            $notificacion = $this->notificacionService->getById($id);
            $this->authorize('update', $notificacion);

            $notificacion = $this->notificacionService->marcarComoLeida($id);

            return $this->successResponse($notificacion, 'Notificación marcada como leída exitosamente');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Notificación no encontrada');
        }
    }

    public function marcarTodasComoLeidas(Request $request): JsonResponse
    {
        $usuarioId = $request->get('usuario_id');
        
        if (!$usuarioId) {
            return $this->errorResponse('El parámetro usuario_id es requerido', 400);
        }

        $this->notificacionService->marcarTodasComoLeidas($usuarioId);

        return $this->successResponse(null, 'Todas las notificaciones marcadas como leídas exitosamente');
    }
}

