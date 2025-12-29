<?php

namespace App\Repositories\Equipos;

use App\Models\Equipo\Equipo;
use App\Repositories\Equipos\Contracts\EquipoRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class EquipoRepository implements EquipoRepositoryInterface
{
    public function __construct(
        private readonly Equipo $model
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

    public function find(int $id, array $with = []): ?Equipo
    {
        return $this->model->with($with)->find($id);
    }

    public function findOrFail(int $id, array $with = []): Equipo
    {
        return $this->model->with($with)->findOrFail($id);
    }

    public function findByCategoria(int $categoriaId, array $with = []): Collection
    {
        return $this->model->with($with)->where('categoria_id', $categoriaId)->get();
    }

    public function findByEntrenador(int $entrenadorId, array $with = []): Collection
    {
        return $this->model->with($with)->where('entrenador_id', $entrenadorId)->get();
    }

    public function create(array $data): Equipo
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): bool
    {
        $equipo = $this->findOrFail($id);
        return $equipo->update($data);
    }

    public function delete(int $id): bool
    {
        $equipo = $this->findOrFail($id);
        return $equipo->delete();
    }

    public function search(array $filters, array $with = []): Collection
    {
        $query = $this->model->with($with);

        if (isset($filters['nombre'])) {
            $query->where('nombre', 'like', '%' . $filters['nombre'] . '%');
        }

        if (isset($filters['categoria_id'])) {
            $query->where('categoria_id', $filters['categoria_id']);
        }

        if (isset($filters['entrenador_id'])) {
            $query->where('entrenador_id', $filters['entrenador_id']);
        }

        return $query->get();
    }
}

