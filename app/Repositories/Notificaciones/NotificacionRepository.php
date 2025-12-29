<?php

namespace App\Repositories\Notificaciones;

use App\Models\Notificacion\Notificacion;
use App\Repositories\Notificaciones\Contracts\NotificacionRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class NotificacionRepository implements NotificacionRepositoryInterface
{
    public function __construct(
        private readonly Notificacion $model
    ) {
    }

    public function all(array $with = []): Collection
    {
        return $this->model->with($with)->get();
    }

    public function paginate(int $perPage = 15, array $with = []): LengthAwarePaginator
    {
        return $this->model->with($with)->paginate($perPage);
    }

    public function find(int $id, array $with = []): ?Notificacion
    {
        return $this->model->with($with)->find($id);
    }

    public function findOrFail(int $id, array $with = []): Notificacion
    {
        return $this->model->with($with)->findOrFail($id);
    }

    public function findByUsuario(int $usuarioId, array $with = []): Collection
    {
        return $this->model->with($with)->where('usuario_id', $usuarioId)->get();
    }

    public function findNoLeidasByUsuario(int $usuarioId, array $with = []): Collection
    {
        return $this->model->with($with)
            ->where('usuario_id', $usuarioId)
            ->where('leida', false)
            ->get();
    }

    public function findLeidasByUsuario(int $usuarioId, array $with = []): Collection
    {
        return $this->model->with($with)
            ->where('usuario_id', $usuarioId)
            ->where('leida', true)
            ->get();
    }

    public function marcarComoLeida(int $id): bool
    {
        $notificacion = $this->findOrFail($id);
        return $notificacion->update(['leida' => true]);
    }

    public function marcarTodasComoLeidas(int $usuarioId): bool
    {
        return $this->model->where('usuario_id', $usuarioId)
            ->where('leida', false)
            ->update(['leida' => true]);
    }

    public function create(array $data): Notificacion
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): bool
    {
        $notificacion = $this->findOrFail($id);
        return $notificacion->update($data);
    }

    public function delete(int $id): bool
    {
        $notificacion = $this->findOrFail($id);
        return $notificacion->delete();
    }
}

