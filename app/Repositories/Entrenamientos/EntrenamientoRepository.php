<?php

namespace App\Repositories\Entrenamientos;

use App\Models\Entrenamiento\Entrenamiento;
use App\Repositories\Entrenamientos\Contracts\EntrenamientoRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class EntrenamientoRepository implements EntrenamientoRepositoryInterface
{
    public function __construct(
        private readonly Entrenamiento $model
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

    public function find(int $id, array $with = []): ?Entrenamiento
    {
        return $this->model->with($with)->find($id);
    }

    public function findOrFail(int $id, array $with = []): Entrenamiento
    {
        return $this->model->with($with)->findOrFail($id);
    }

    public function findByEquipo(int $equipoId, array $with = []): Collection
    {
        return $this->model->with($with)
            ->where('equipo_id', $equipoId)
            ->get();
    }

    public function findByEntrenador(int $entrenadorId, array $with = []): Collection
    {
        return $this->model->with($with)
            ->where('entrenador_id', $entrenadorId)
            ->get();
    }

    public function findByCancha(int $canchaId, array $with = []): Collection
    {
        return $this->model->with($with)
            ->where('cancha_id', $canchaId)
            ->get();
    }

    public function findByFecha(string $fecha, array $with = []): Collection
    {
        return $this->model->with($with)
            ->whereDate('fecha', $fecha)
            ->get();
    }

    public function findByRangoFechas(string $fechaInicio, string $fechaFin, array $with = []): Collection
    {
        return $this->model->with($with)
            ->whereBetween('fecha', [$fechaInicio, $fechaFin])
            ->get();
    }

    public function create(array $data): Entrenamiento
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): bool
    {
        $entrenamiento = $this->findOrFail($id);
        return $entrenamiento->update($data);
    }

    public function delete(int $id): bool
    {
        $entrenamiento = $this->findOrFail($id);
        return $entrenamiento->delete();
    }
}

