<?php

namespace App\Services\Jugadores;

use App\Models\Jugador\Asistencia;
use App\Repositories\Jugadores\Contracts\AsistenciaRepositoryInterface;
use App\Services\Jugadores\Contracts\AsistenciaServiceInterface;
use Illuminate\Database\Eloquent\Collection;
use Carbon\Carbon;

class AsistenciaService implements AsistenciaServiceInterface
{
    public function __construct(
        private readonly AsistenciaRepositoryInterface $asistenciaRepository
    ) {
    }

    public function getAll(array $with = []): Collection
    {
        return $this->asistenciaRepository->all($with);
    }

    public function getById(int $id, array $with = []): Asistencia
    {
        return $this->asistenciaRepository->findOrFail($id, $with);
    }

    public function getByJugador(int $jugadorId, array $with = []): Collection
    {
        return $this->asistenciaRepository->findByJugador($jugadorId, $with);
    }

    public function getByFecha(\Carbon\Carbon $fecha, array $with = []): Collection
    {
        return $this->asistenciaRepository->findByFecha($fecha, $with);
    }

    public function getByEstado(string $estado, array $with = []): Collection
    {
        return $this->asistenciaRepository->findByEstado($estado, $with);
    }

    public function getByJugadorRangoFechas(int $jugadorId, \Carbon\Carbon $fechaInicio, \Carbon\Carbon $fechaFin, array $with = []): Collection
    {
        if ($fechaInicio->greaterThan($fechaFin)) {
            throw new \InvalidArgumentException('La fecha de inicio debe ser anterior a la fecha de fin');
        }

        return $this->asistenciaRepository->findByJugadorRangoFechas($jugadorId, $fechaInicio, $fechaFin, $with);
    }

    public function create(array $data): Asistencia
    {
        // Establecer fecha si no está presente
        if (!isset($data['fecha'])) {
            $data['fecha'] = Carbon::now();
        }

        return $this->asistenciaRepository->create($data);
    }

    public function update(int $id, array $data): Asistencia
    {
        $this->asistenciaRepository->update($id, $data);
        return $this->asistenciaRepository->findOrFail($id);
    }

    public function delete(int $id): bool
    {
        return $this->asistenciaRepository->delete($id);
    }
}

