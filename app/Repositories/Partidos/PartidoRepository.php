<?php

namespace App\Repositories\Partidos;

use App\Models\Partido\Partido;
use App\Repositories\Partidos\Contracts\PartidoRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class PartidoRepository implements PartidoRepositoryInterface
{
    public function __construct(
        private readonly Partido $model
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

    public function find(int $id, array $with = []): ?Partido
    {
        return $this->model->with($with)->find($id);
    }

    public function findOrFail(int $id, array $with = []): Partido
    {
        return $this->model->with($with)->findOrFail($id);
    }

    public function findByTorneo(int $torneoId, array $with = []): Collection
    {
        return $this->model->with($with)->where('torneo_id', $torneoId)->get();
    }

    public function findByFecha(\Carbon\Carbon $fecha, array $with = []): Collection
    {
        return $this->model->with($with)->whereDate('fecha', $fecha)->get();
    }

    public function findByRangoFechas(\Carbon\Carbon $fechaInicio, \Carbon\Carbon $fechaFin, array $with = []): Collection
    {
        return $this->model->with($with)
            ->whereBetween('fecha', [$fechaInicio, $fechaFin])
            ->get();
    }

    public function create(array $data): Partido
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): bool
    {
        $partido = $this->findOrFail($id);
        return $partido->update($data);
    }

    public function delete(int $id): bool
    {
        $partido = $this->findOrFail($id);
        return $partido->delete();
    }
}

