<?php

namespace App\Repositories\Notificaciones\Contracts;

use App\Models\Notificacion\Notificacion;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface NotificacionRepositoryInterface
{
    /**
     * Obtener todas las notificaciones
     */
    public function all(array $with = []): Collection;

    /**
     * Obtener notificaciones paginadas
     */
    public function paginate(int $perPage = 15, array $with = []): LengthAwarePaginator;

    /**
     * Buscar notificación por ID
     */
    public function find(int $id, array $with = []): ?Notificacion;

    /**
     * Buscar notificación por ID o lanzar excepción
     */
    public function findOrFail(int $id, array $with = []): Notificacion;

    /**
     * Buscar notificaciones por usuario
     */
    public function findByUsuario(int $usuarioId, array $with = []): Collection;

    /**
     * Buscar notificaciones no leídas por usuario
     */
    public function findNoLeidasByUsuario(int $usuarioId, array $with = []): Collection;

    /**
     * Buscar notificaciones leídas por usuario
     */
    public function findLeidasByUsuario(int $usuarioId, array $with = []): Collection;

    /**
     * Marcar notificación como leída
     */
    public function marcarComoLeida(int $id): bool;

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
    public function update(int $id, array $data): bool;

    /**
     * Eliminar una notificación
     */
    public function delete(int $id): bool;
}

