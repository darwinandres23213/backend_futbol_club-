<?php

namespace App\Services\Notificaciones\Contracts;

use App\Models\Notificacion\Notificacion;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface NotificacionServiceInterface
{
    /**
     * Obtener todas las notificaciones
     */
    public function getAll(array $with = []): Collection;

    /**
     * Obtener notificaciones paginadas
     */
    public function getPaginated(int $perPage = 15, array $with = []): LengthAwarePaginator;

    /**
     * Obtener notificación por ID
     */
    public function getById(int $id, array $with = []): Notificacion;

    /**
     * Obtener notificaciones por usuario
     */
    public function getByUsuario(int $usuarioId, array $with = []): Collection;

    /**
     * Obtener notificaciones no leídas por usuario
     */
    public function getNoLeidasByUsuario(int $usuarioId, array $with = []): Collection;

    /**
     * Obtener notificaciones leídas por usuario
     */
    public function getLeidasByUsuario(int $usuarioId, array $with = []): Collection;

    /**
     * Marcar notificación como leída
     */
    public function marcarComoLeida(int $id): Notificacion;

    /**
     * Marcar todas las notificaciones de un usuario como leídas
     */
    public function marcarTodasComoLeidas(int $usuarioId): bool;

    /**
     * Crear una nueva notificación
     */
    public function create(array $data): Notificacion;

    /**
     * Actualizar una notificación
     */
    public function update(int $id, array $data): Notificacion;

    /**
     * Eliminar una notificación
     */
    public function delete(int $id): bool;
}

