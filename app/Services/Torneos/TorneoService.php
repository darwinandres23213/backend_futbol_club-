<?php

namespace App\Services\Torneos;

use App\Models\Torneo\Torneo;
use App\Repositories\Torneos\Contracts\TorneoRepositoryInterface;
use App\Services\Torneos\Contracts\TorneoServiceInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class TorneoService implements TorneoServiceInterface
{
    public function __construct(
        private readonly TorneoRepositoryInterface $torneoRepository
    ) {
    }

    public function getAll(array $with = []): Collection
    {
        return $this->torneoRepository->all($with);
    }

    public function getPaginated(int $perPage = 15, array $with = []): LengthAwarePaginator
    {
        return $this->torneoRepository->paginate($perPage, $with);
    }

    public function getById(int $id, array $with = []): Torneo
    {
        return $this->torneoRepository->findOrFail($id, $with);
    }

    public function getByTemporada(string $temporada, array $with = []): Collection
    {
        return $this->torneoRepository->findByTemporada($temporada, $with);
    }

    public function create(array $data): Torneo
    {
        return $this->torneoRepository->create($data);
    }

    public function update(int $id, array $data): Torneo
    {
        $this->torneoRepository->update($id, $data);
        return $this->torneoRepository->findOrFail($id);
    }

    public function delete(int $id): bool
    {
        return $this->torneoRepository->delete($id);
    }
}

