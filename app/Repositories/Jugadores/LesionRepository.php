<?php

namespace App\Repositories\Jugadores;

use App\Models\Jugador\Lesion;
use App\Repositories\Jugadores\Contracts\LesionRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class LesionRepository implements LesionRepositoryInterface
{
    public function __construct(
        private readonly Lesion $model
    ) {
    }

    public function all(array $with = []): Collection
    {
        return $this->model->with($with)->get();
    }

    public function find(int $id, array $with = []): ?Lesion
    {
        return $this->model->with($with)->find($id);
    }

    public function findOrFail(int $id, array $with = []): Lesion
    {
        return $this->model->with($with)->findOrFail($id);
    }

    public function findByJugador(int $jugadorId, array $with = []): Collection
    {
        return $this->model->with($with)->where('jugador_id', $jugadorId)->get();
    }

    public function findActivasByJugador(int $jugadorId, array $with = []): Collection
    {
        return $this->model->with($with)
            ->where('jugador_id', $jugadorId)
            ->where('estado', 'activa')
            ->get();
    }

    public function findByEstado(string $estado, array $with = []): Collection
    {
        return $this->model->with($with)->where('estado', $estado)->get();
    }

    public function findByGravedad(string $gravedad, array $with = []): Collection
    {
        return $this->model->with($with)->where('gravedad', $gravedad)->get();
    }

    public function create(array $data): Lesion
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): bool
    {
        $lesion = $this->findOrFail($id);
        return $lesion->update($data);
    }

    public function delete(int $id): bool
    {
        $lesion = $this->findOrFail($id);
        return $lesion->delete();
    }
}

