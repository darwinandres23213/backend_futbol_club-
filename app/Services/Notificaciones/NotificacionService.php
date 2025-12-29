<?php

namespace App\Services\Notificaciones;

use App\Models\Notificacion\Notificacion;
use App\Repositories\Notificaciones\Contracts\NotificacionRepositoryInterface;
use App\Services\Notificaciones\Contracts\NotificacionServiceInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Carbon\Carbon;

class NotificacionService implements NotificacionServiceInterface
{
    public function __construct(
        private readonly NotificacionRepositoryInterface $notificacionRepository
    ) {
    }

    public function getAll(array $with = []): Collection
    {
        return $this->notificacionRepository->all($with);
    }

    public function getPaginated(int $perPage = 15, array $with = []): LengthAwarePaginator
    {
        return $this->notificacionRepository->paginate($perPage, $with);
    }

    public function getById(int $id, array $with = []): Notificacion
    {
        return $this->notificacionRepository->findOrFail($id, $with);
    }

    public function getByUsuario(int $usuarioId, array $with = []): Collection
    {
        return $this->notificacionRepository->findByUsuario($usuarioId, $with);
    }

    public function getNoLeidasByUsuario(int $usuarioId, array $with = []): Collection
    {
        return $this->notificacionRepository->findNoLeidasByUsuario($usuarioId, $with);
    }

    public function getLeidasByUsuario(int $usuarioId, array $with = []): Collection
    {
        return $this->notificacionRepository->findLeidasByUsuario($usuarioId, $with);
    }

    public function marcarComoLeida(int $id): Notificacion
    {
        $this->notificacionRepository->marcarComoLeida($id);
        return $this->notificacionRepository->findOrFail($id);
    }

    public function marcarTodasComoLeidas(int $usuarioId): bool
    {
        return $this->notificacionRepository->marcarTodasComoLeidas($usuarioId);
    }

    public function create(array $data): Notificacion
    {
        // Establecer fecha_envio si no está presente
        if (!isset($data['fecha_envio'])) {
            $data['fecha_envio'] = Carbon::now();
        }

        // Establecer leida como false por defecto
        if (!isset($data['leida'])) {
            $data['leida'] = false;
        }

        return $this->notificacionRepository->create($data);
    }

    public function update(int $id, array $data): Notificacion
    {
        $this->notificacionRepository->update($id, $data);
        return $this->notificacionRepository->findOrFail($id);
    }

    public function delete(int $id): bool
    {
        return $this->notificacionRepository->delete($id);
    }
}

