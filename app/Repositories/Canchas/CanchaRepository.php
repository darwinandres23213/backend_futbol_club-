<?php

namespace App\Repositories\Canchas;

use App\Models\Cancha\Cancha;
use App\Repositories\Canchas\Contracts\CanchaRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class CanchaRepository implements CanchaRepositoryInterface
{
    public function __construct(
        private readonly Cancha $model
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

    public function find(int $id, array $with = []): ?Cancha
    {
        return $this->model->with($with)->find($id);
    }

    public function findOrFail(int $id, array $with = []): Cancha
    {
        return $this->model->with($with)->findOrFail($id);
    }

    public function findByTipo(string $tipo, array $with = []): Collection
    {
        return $this->model->with($with)
            ->where('tipo', $tipo)
            ->get();
    }

    public function create(array $data): Cancha
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): bool
    {
        $cancha = $this->findOrFail($id);
        return $cancha->update($data);
    }

    public function delete(int $id): bool
    {
        $cancha = $this->findOrFail($id);
        return $cancha->delete();
    }
}

