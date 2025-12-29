<?php

namespace App\Repositories\Partidos;

use App\Models\Partido\DetallePartido;
use App\Repositories\Partidos\Contracts\DetallePartidoRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class DetallePartidoRepository implements DetallePartidoRepositoryInterface
{
    public function __construct(
        private readonly DetallePartido $model
    ) {
    }

    public function all(array $with = []): Collection
    {
        return $this->model->with($with)->get();
    }

    public function find(int $id, array $with = []): ?DetallePartido
    {
        return $this->model->with($with)->find($id);
    }

    public function findOrFail(int $id, array $with = []): DetallePartido
    {
        return $this->model->with($with)->findOrFail($id);
    }

    public function findByPartido(int $partidoId, array $with = []): Collection
    {
        return $this->model->with($with)->where('partido_id', $partidoId)->get();
    }

    public function findByEquipo(int $equipoId, array $with = []): Collection
    {
        return $this->model->with($with)->where('equipo_id', $equipoId)->get();
    }

    public function create(array $data): DetallePartido
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): bool
    {
        $detalle = $this->findOrFail($id);
        return $detalle->update($data);
    }

    public function delete(int $id): bool
    {
        $detalle = $this->findOrFail($id);
        return $detalle->delete();
    }
}

