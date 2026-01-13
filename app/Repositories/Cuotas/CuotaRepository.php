<?php

namespace App\Repositories\Cuotas;

use App\Models\Cuota\Cuota;
use App\Repositories\Cuotas\Contracts\CuotaRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class CuotaRepository implements CuotaRepositoryInterface
{
    public function __construct(
        private readonly Cuota $model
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

    public function find(int $id, array $with = []): ?Cuota
    {
        return $this->model->with($with)->find($id);
    }

    public function findOrFail(int $id, array $with = []): Cuota
    {
        return $this->model->with($with)->findOrFail($id);
    }

    public function findByCategoria(int $categoriaId, array $with = []): Collection
    {
        return $this->model->with($with)->where('categoria_id', $categoriaId)->get();
    }

    public function findActivaByCategoria(int $categoriaId, Carbon $fecha, array $with = []): ?Cuota
    {
        // Como ya no hay fechas, devolvemos la última cuota creada de esa categoría
        return $this->model->with($with)
            ->where('categoria_id', $categoriaId)
            ->orderBy('created_at', 'desc')
            ->first();
    }

    public function create(array $data): Cuota
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): bool
    {
        $cuota = $this->findOrFail($id);
        return $cuota->update($data);
    }

    public function delete(int $id): bool
    {
        $cuota = $this->findOrFail($id);
        return $cuota->delete();
    }
}

