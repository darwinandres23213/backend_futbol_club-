<?php

namespace App\Services\Cuotas;

use App\Models\Cuota\Cuota;
use App\Repositories\Cuotas\Contracts\CuotaRepositoryInterface;
use App\Services\Cuotas\Contracts\CuotaServiceInterface;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class CuotaService implements CuotaServiceInterface
{
    public function __construct(
        private readonly CuotaRepositoryInterface $cuotaRepository
    ) {
    }

    public function getAll(array $with = []): Collection
    {
        $defaultWith = ['categoria'];
        $with = array_merge($defaultWith, $with);
        return $this->cuotaRepository->all($with);
    }

    public function getPaginated(int $perPage = 15, array $with = []): LengthAwarePaginator
    {
        $defaultWith = ['categoria'];
        $with = array_merge($defaultWith, $with);
        return $this->cuotaRepository->paginate($perPage, $with);
    }

    public function getById(int $id, array $with = []): Cuota
    {
        $defaultWith = ['categoria'];
        $with = array_merge($defaultWith, $with);
        return $this->cuotaRepository->findOrFail($id, $with);
    }

    public function getByCategoria(int $categoriaId, array $with = []): Collection
    {
        return $this->cuotaRepository->findByCategoria($categoriaId, $with);
    }

    public function getActivaByCategoria(int $categoriaId, Carbon $fecha = null, array $with = []): ?Cuota
    {
        $fecha = $fecha ?? Carbon::now();
        return $this->cuotaRepository->findActivaByCategoria($categoriaId, $fecha, $with);
    }

    public function create(array $data): Cuota
    {
        return $this->cuotaRepository->create($data);
    }

    public function update(int $id, array $data): Cuota
    {
        $this->cuotaRepository->update($id, $data);
        return $this->cuotaRepository->findOrFail($id);
    }

    public function delete(int $id): bool
    {
        return $this->cuotaRepository->delete($id);
    }
}

