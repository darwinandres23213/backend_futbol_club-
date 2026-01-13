<?php

namespace App\Services\Canchas;

use App\Models\Cancha\Cancha;
use App\Repositories\Canchas\Contracts\CanchaRepositoryInterface;
use App\Services\Canchas\Contracts\CanchaServiceInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class CanchaService implements CanchaServiceInterface
{
    public function __construct(
        private readonly CanchaRepositoryInterface $canchaRepository
    ) {
    }

    public function getAll(array $with = []): Collection
    {
        return $this->canchaRepository->all($with);
    }

    public function getPaginated(int $perPage = 15, array $with = []): LengthAwarePaginator
    {
        return $this->canchaRepository->paginate($perPage, $with);
    }

    public function getById(int $id, array $with = []): Cancha
    {
        return $this->canchaRepository->findOrFail($id, $with);
    }

    public function getByTipo(string $tipo, array $with = []): Collection
    {
        return $this->canchaRepository->findByTipo($tipo, $with);
    }

    public function create(array $data): Cancha
    {
        return $this->canchaRepository->create($data);
    }

    public function update(int $id, array $data): Cancha
    {
        $this->canchaRepository->update($id, $data);
        return $this->canchaRepository->findOrFail($id);
    }

    public function delete(int $id): bool
    {
        return $this->canchaRepository->delete($id);
    }
}

