<?php

namespace App\Services\Entrenamientos;

use App\Models\Entrenamiento\Entrenamiento;
use App\Repositories\Entrenamientos\Contracts\EntrenamientoRepositoryInterface;
use App\Services\Entrenamientos\Contracts\EntrenamientoServiceInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class EntrenamientoService implements EntrenamientoServiceInterface
{
    public function __construct(
        private readonly EntrenamientoRepositoryInterface $entrenamientoRepository
    ) {
    }

    public function getAll(array $with = []): Collection
    {
        $defaultWith = ['equipo', 'entrenador.usuario', 'cancha'];
        $with = array_merge($defaultWith, $with);
        return $this->entrenamientoRepository->all($with);
    }

    public function getPaginated(int $perPage = 15, array $with = []): LengthAwarePaginator
    {
        $defaultWith = ['equipo', 'entrenador.usuario', 'cancha'];
        $with = array_merge($defaultWith, $with);
        return $this->entrenamientoRepository->paginate($perPage, $with);
    }

    public function getById(int $id, array $with = []): Entrenamiento
    {
        return $this->entrenamientoRepository->findOrFail($id, $with);
    }

    public function getByEquipo(int $equipoId, array $with = []): Collection
    {
        return $this->entrenamientoRepository->findByEquipo($equipoId, $with);
    }

    public function getByEntrenador(int $entrenadorId, array $with = []): Collection
    {
        return $this->entrenamientoRepository->findByEntrenador($entrenadorId, $with);
    }

    public function getByCancha(int $canchaId, array $with = []): Collection
    {
        return $this->entrenamientoRepository->findByCancha($canchaId, $with);
    }

    public function getByFecha(string $fecha, array $with = []): Collection
    {
        return $this->entrenamientoRepository->findByFecha($fecha, $with);
    }

    public function getByRangoFechas(string $fechaInicio, string $fechaFin, array $with = []): Collection
    {
        return $this->entrenamientoRepository->findByRangoFechas($fechaInicio, $fechaFin, $with);
    }

    public function create(array $data): Entrenamiento
    {
        return $this->entrenamientoRepository->create($data);
    }

    public function update(int $id, array $data): Entrenamiento
    {
        $this->entrenamientoRepository->update($id, $data);
        return $this->entrenamientoRepository->findOrFail($id);
    }

    public function delete(int $id): bool
    {
        return $this->entrenamientoRepository->delete($id);
    }
}

