<?php

namespace App\Repositories\Torneos;

use App\Models\Torneo\Torneo;
use App\Repositories\Torneos\Contracts\TorneoRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class TorneoRepository implements TorneoRepositoryInterface
{
    public function __construct(
        private readonly Torneo $model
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

    public function find(int $id, array $with = []): ?Torneo
    {
        return $this->model->with($with)->find($id);
    }

    public function findOrFail(int $id, array $with = []): Torneo
    {
        return $this->model->with($with)->findOrFail($id);
    }

    public function findByTemporada(string $temporada, array $with = []): Collection
    {
        return $this->model->with($with)->where('temporada', $temporada)->get();
    }

    public function create(array $data): Torneo
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): bool
    {
        $torneo = $this->findOrFail($id);
        return $torneo->update($data);
    }

    public function delete(int $id): bool
    {
        $torneo = $this->findOrFail($id);
        return $torneo->delete();
    }
}

