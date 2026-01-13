<?php

namespace App\Services\Equipos;

use App\Models\Equipo\Equipo;
use App\Repositories\Equipos\Contracts\EquipoRepositoryInterface;
use App\Services\Equipos\Contracts\EquipoServiceInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class EquipoService implements EquipoServiceInterface
{
    public function __construct(
        private readonly EquipoRepositoryInterface $equipoRepository
    ) {
    }

    public function getAll(array $with = []): Collection
    {
        $defaultWith = ['categoria', 'entrenador.usuario'];
        $with = array_merge($defaultWith, $with);
        return $this->equipoRepository->all($with);
    }

    public function getPaginated(int $perPage = 15, array $with = []): LengthAwarePaginator
    {
        $defaultWith = ['categoria', 'entrenador.usuario'];
        $with = array_merge($defaultWith, $with);
        return $this->equipoRepository->paginate($perPage, $with);
    }

    public function getById(int $id, array $with = []): Equipo
    {
        return $this->equipoRepository->findOrFail($id, $with);
    }

    public function getByCategoria(int $categoriaId, array $with = []): Collection
    {
        return $this->equipoRepository->findByCategoria($categoriaId, $with);
    }

    public function getByEntrenador(int $entrenadorId, array $with = []): Collection
    {
        return $this->equipoRepository->findByEntrenador($entrenadorId, $with);
    }

    public function create(array $data): Equipo
    {
        return $this->equipoRepository->create($data);
    }

    public function update(int $id, array $data): Equipo
    {
        $this->equipoRepository->update($id, $data);
        return $this->equipoRepository->findOrFail($id);
    }

    public function delete(int $id): bool
    {
        return $this->equipoRepository->delete($id);
    }

    public function search(array $filters, array $with = []): Collection
    {
        return $this->equipoRepository->search($filters, $with);
    }
}

