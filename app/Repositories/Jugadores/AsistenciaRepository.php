<?php

namespace App\Repositories\Jugadores;

use App\Models\Jugador\Asistencia;
use App\Repositories\Jugadores\Contracts\AsistenciaRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class AsistenciaRepository implements AsistenciaRepositoryInterface
{
    public function __construct(
        private readonly Asistencia $model
    ) {
    }

    public function all(array $with = []): Collection
    {
        return $this->model->with($with)->get();
    }

    public function find(int $id, array $with = []): ?Asistencia
    {
        return $this->model->with($with)->find($id);
    }

    public function findOrFail(int $id, array $with = []): Asistencia
    {
        return $this->model->with($with)->findOrFail($id);
    }

    public function findByJugador(int $jugadorId, array $with = []): Collection
    {
        return $this->model->with($with)->where('jugador_id', $jugadorId)->get();
    }

    public function findByFecha(\Carbon\Carbon $fecha, array $with = []): Collection
    {
        return $this->model->with($with)->whereDate('fecha', $fecha)->get();
    }

    public function findByEstado(string $estado, array $with = []): Collection
    {
        return $this->model->with($with)->where('estado', $estado)->get();
    }

    public function findByJugadorRangoFechas(int $jugadorId, \Carbon\Carbon $fechaInicio, \Carbon\Carbon $fechaFin, array $with = []): Collection
    {
        return $this->model->with($with)
            ->where('jugador_id', $jugadorId)
            ->whereBetween('fecha', [$fechaInicio, $fechaFin])
            ->get();
    }

    public function create(array $data): Asistencia
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): bool
    {
        $asistencia = $this->findOrFail($id);
        return $asistencia->update($data);
    }

    public function delete(int $id): bool
    {
        $asistencia = $this->findOrFail($id);
        return $asistencia->delete();
    }
}

