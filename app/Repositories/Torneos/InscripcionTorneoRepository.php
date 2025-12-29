<?php

namespace App\Repositories\Torneos;

use App\Models\Torneo\InscripcionTorneo;
use App\Repositories\Torneos\Contracts\InscripcionTorneoRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class InscripcionTorneoRepository implements InscripcionTorneoRepositoryInterface
{
    public function __construct(
        private readonly InscripcionTorneo $model
    ) {
    }

    public function all(array $with = []): Collection
    {
        return $this->model->with($with)->get();
    }

    public function find(int $id, array $with = []): ?InscripcionTorneo
    {
        return $this->model->with($with)->find($id);
    }

    public function findOrFail(int $id, array $with = []): InscripcionTorneo
    {
        return $this->model->with($with)->findOrFail($id);
    }

    public function findByTorneo(int $torneoId, array $with = []): Collection
    {
        return $this->model->with($with)->where('torneo_id', $torneoId)->get();
    }

    public function findByEquipo(int $equipoId, array $with = []): Collection
    {
        return $this->model->with($with)->where('equipo_id', $equipoId)->get();
    }

    public function findByTorneoEquipo(int $torneoId, int $equipoId, array $with = []): ?InscripcionTorneo
    {
        return $this->model->with($with)
            ->where('torneo_id', $torneoId)
            ->where('equipo_id', $equipoId)
            ->first();
    }

    public function findByEstado(string $estado, array $with = []): Collection
    {
        return $this->model->with($with)->where('estado', $estado)->get();
    }

    public function create(array $data): InscripcionTorneo
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): bool
    {
        $inscripcion = $this->findOrFail($id);
        return $inscripcion->update($data);
    }

    public function delete(int $id): bool
    {
        $inscripcion = $this->findOrFail($id);
        return $inscripcion->delete();
    }
}

