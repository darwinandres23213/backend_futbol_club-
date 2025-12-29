<?php

namespace App\Services\Jugadores;

use App\Models\Jugador\Lesion;
use App\Repositories\Jugadores\Contracts\LesionRepositoryInterface;
use App\Services\Jugadores\Contracts\LesionServiceInterface;
use Illuminate\Database\Eloquent\Collection;
use Carbon\Carbon;

class LesionService implements LesionServiceInterface
{
    public function __construct(
        private readonly LesionRepositoryInterface $lesionRepository
    ) {
    }

    public function getAll(array $with = []): Collection
    {
        return $this->lesionRepository->all($with);
    }

    public function getById(int $id, array $with = []): Lesion
    {
        return $this->lesionRepository->findOrFail($id, $with);
    }

    public function getByJugador(int $jugadorId, array $with = []): Collection
    {
        return $this->lesionRepository->findByJugador($jugadorId, $with);
    }

    public function getActivasByJugador(int $jugadorId, array $with = []): Collection
    {
        return $this->lesionRepository->findActivasByJugador($jugadorId, $with);
    }

    public function getByEstado(string $estado, array $with = []): Collection
    {
        return $this->lesionRepository->findByEstado($estado, $with);
    }

    public function getByGravedad(string $gravedad, array $with = []): Collection
    {
        return $this->lesionRepository->findByGravedad($gravedad, $with);
    }

    public function create(array $data): Lesion
    {
        // Validar que fecha_inicio sea anterior a fecha_fin si ambas están presentes
        if (isset($data['fecha_inicio']) && isset($data['fecha_fin'])) {
            $fechaInicio = Carbon::parse($data['fecha_inicio']);
            $fechaFin = Carbon::parse($data['fecha_fin']);

            if ($fechaInicio->greaterThan($fechaFin)) {
                throw new \InvalidArgumentException('La fecha de inicio debe ser anterior a la fecha de fin');
            }
        }

        // Establecer estado como 'activa' por defecto si no está presente
        if (!isset($data['estado'])) {
            $data['estado'] = 'activa';
        }

        return $this->lesionRepository->create($data);
    }

    public function update(int $id, array $data): Lesion
    {
        // Validar que fecha_inicio sea anterior a fecha_fin si ambas están presentes
        if (isset($data['fecha_inicio']) && isset($data['fecha_fin'])) {
            $fechaInicio = Carbon::parse($data['fecha_inicio']);
            $fechaFin = Carbon::parse($data['fecha_fin']);

            if ($fechaInicio->greaterThan($fechaFin)) {
                throw new \InvalidArgumentException('La fecha de inicio debe ser anterior a la fecha de fin');
            }
        }

        $this->lesionRepository->update($id, $data);
        return $this->lesionRepository->findOrFail($id);
    }

    public function delete(int $id): bool
    {
        return $this->lesionRepository->delete($id);
    }
}

