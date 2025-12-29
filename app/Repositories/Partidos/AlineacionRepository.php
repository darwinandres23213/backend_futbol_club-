<?php

namespace App\Repositories\Partidos;

use App\Models\Partido\Alineacion;
use App\Repositories\Partidos\Contracts\AlineacionRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class AlineacionRepository implements AlineacionRepositoryInterface
{
    public function __construct(
        private readonly Alineacion $model
    ) {
    }

    public function all(array $with = []): Collection
    {
        return $this->model->with($with)->get();
    }

    public function find(int $id, array $with = []): ?Alineacion
    {
        return $this->model->with($with)->find($id);
    }

    public function findOrFail(int $id, array $with = []): Alineacion
    {
        return $this->model->with($with)->findOrFail($id);
    }

    public function findByPartido(int $partidoId, array $with = []): Collection
    {
        return $this->model->with($with)->where('partido_id', $partidoId)->get();
    }

    public function findByJugador(int $jugadorId, array $with = []): Collection
    {
        return $this->model->with($with)->where('jugador_id', $jugadorId)->get();
    }

    public function create(array $data): Alineacion
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): bool
    {
        $alineacion = $this->findOrFail($id);
        return $alineacion->update($data);
    }

    public function delete(int $id): bool
    {
        $alineacion = $this->findOrFail($id);
        return $alineacion->delete();
    }
}

