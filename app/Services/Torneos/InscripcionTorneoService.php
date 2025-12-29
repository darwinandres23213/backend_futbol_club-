<?php

namespace App\Services\Torneos;

use App\Models\Torneo\InscripcionTorneo;
use App\Repositories\Torneos\Contracts\InscripcionTorneoRepositoryInterface;
use App\Services\Torneos\Contracts\InscripcionTorneoServiceInterface;
use Illuminate\Database\Eloquent\Collection;

class InscripcionTorneoService implements InscripcionTorneoServiceInterface
{
    public function __construct(
        private readonly InscripcionTorneoRepositoryInterface $inscripcionTorneoRepository
    ) {
    }

    public function getAll(array $with = []): Collection
    {
        return $this->inscripcionTorneoRepository->all($with);
    }

    public function getById(int $id, array $with = []): InscripcionTorneo
    {
        return $this->inscripcionTorneoRepository->findOrFail($id, $with);
    }

    public function getByTorneo(int $torneoId, array $with = []): Collection
    {
        return $this->inscripcionTorneoRepository->findByTorneo($torneoId, $with);
    }

    public function getByEquipo(int $equipoId, array $with = []): Collection
    {
        return $this->inscripcionTorneoRepository->findByEquipo($equipoId, $with);
    }

    public function getByTorneoEquipo(int $torneoId, int $equipoId, array $with = []): ?InscripcionTorneo
    {
        return $this->inscripcionTorneoRepository->findByTorneoEquipo($torneoId, $equipoId, $with);
    }

    public function getByEstado(string $estado, array $with = []): Collection
    {
        return $this->inscripcionTorneoRepository->findByEstado($estado, $with);
    }

    public function create(array $data): InscripcionTorneo
    {
        // Validar que no exista ya una inscripción para este equipo en este torneo
        $inscripcionExistente = $this->inscripcionTorneoRepository->findByTorneoEquipo(
            $data['torneo_id'],
            $data['equipo_id']
        );

        if ($inscripcionExistente) {
            throw new \InvalidArgumentException('El equipo ya está inscrito en este torneo');
        }

        return $this->inscripcionTorneoRepository->create($data);
    }

    public function update(int $id, array $data): InscripcionTorneo
    {
        $this->inscripcionTorneoRepository->update($id, $data);
        return $this->inscripcionTorneoRepository->findOrFail($id);
    }

    public function delete(int $id): bool
    {
        return $this->inscripcionTorneoRepository->delete($id);
    }
}

