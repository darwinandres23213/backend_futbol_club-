<?php

namespace App\Repositories\Jugadores;

use App\Models\Jugador\Jugador;
use App\Repositories\Jugadores\Contracts\JugadorRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class JugadorRepository implements JugadorRepositoryInterface
{
    public function __construct(
        private readonly Jugador $model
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

    public function find(int $id, array $with = []): ?Jugador
    {
        return $this->model->with($with)->find($id);
    }

    public function findOrFail(int $id, array $with = []): Jugador
    {
        return $this->model->with($with)->findOrFail($id);
    }

    public function findByEquipo(int $equipoId, array $with = []): Collection
    {
        return $this->model->with($with)->where('equipo_id', $equipoId)->get();
    }

    public function findByAcudiente(int $acudienteId, array $with = []): Collection
    {
        return $this->model->with($with)->where('acudiente_id', $acudienteId)->get();
    }

    public function findByEstado(string $estado, array $with = []): Collection
    {
        return $this->model->with($with)->where('estado', $estado)->get();
    }

    public function findByPosicion(string $posicion, array $with = []): Collection
    {
        return $this->model->with($with)->where('posicion', $posicion)->get();
    }

    public function create(array $data): Jugador
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): bool
    {
        $jugador = $this->findOrFail($id);
        return $jugador->update($data);
    }

    public function delete(int $id): bool
    {
        $jugador = $this->findOrFail($id);
        return $jugador->delete();
    }

    public function search(array $filters, array $with = []): Collection
    {
        $query = $this->model->with($with);

        if (isset($filters['nombre_completo'])) {
            $query->where('nombre_completo', 'like', '%' . $filters['nombre_completo'] . '%');
        }

        if (isset($filters['estado'])) {
            $query->where('estado', $filters['estado']);
        }

        if (isset($filters['posicion'])) {
            $query->where('posicion', $filters['posicion']);
        }

        if (isset($filters['equipo_id'])) {
            $query->where('equipo_id', $filters['equipo_id']);
        }

        if (isset($filters['acudiente_id'])) {
            $query->where('acudiente_id', $filters['acudiente_id']);
        }

        if (isset($filters['edad_min'])) {
            $query->where('edad', '>=', $filters['edad_min']);
        }

        if (isset($filters['edad_max'])) {
            $query->where('edad', '<=', $filters['edad_max']);
        }

        return $query->get();
    }
}

