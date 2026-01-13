<?php

namespace App\Services\Partidos;

use App\Models\Partido\Partido;
use App\Repositories\Partidos\Contracts\PartidoRepositoryInterface;
use App\Services\Partidos\Contracts\PartidoServiceInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Carbon\Carbon;

class PartidoService implements PartidoServiceInterface
{
    public function __construct(
        private readonly PartidoRepositoryInterface $partidoRepository
    ) {
    }

    public function getAll(array $with = []): Collection
    {
        $defaultWith = ['torneo', 'detallePartidos.equipo', 'alineaciones.jugador'];
        $with = array_merge($defaultWith, $with);
        return $this->partidoRepository->all($with);
    }

    public function getPaginated(int $perPage = 15, array $with = []): LengthAwarePaginator
    {
        $defaultWith = ['torneo', 'detallePartidos.equipo', 'alineaciones.jugador'];
        $with = array_merge($defaultWith, $with);
        return $this->partidoRepository->paginate($perPage, $with);
    }

    public function getById(int $id, array $with = []): Partido
    {
        $defaultWith = ['torneo', 'detallePartidos.equipo', 'alineaciones.jugador'];
        $with = array_merge($defaultWith, $with);
        return $this->partidoRepository->findOrFail($id, $with);
    }

    public function getByTorneo(int $torneoId, array $with = []): Collection
    {
        return $this->partidoRepository->findByTorneo($torneoId, $with);
    }

    public function getByFecha(\Carbon\Carbon $fecha, array $with = []): Collection
    {
        return $this->partidoRepository->findByFecha($fecha, $with);
    }

    public function getByRangoFechas(\Carbon\Carbon $fechaInicio, \Carbon\Carbon $fechaFin, array $with = []): Collection
    {
        // Validar que fechaInicio sea anterior a fechaFin
        if ($fechaInicio->greaterThan($fechaFin)) {
            throw new \InvalidArgumentException('La fecha de inicio debe ser anterior a la fecha de fin');
        }

        return $this->partidoRepository->findByRangoFechas($fechaInicio, $fechaFin, $with);
    }

    public function create(array $data): Partido
    {
        // Validar que hora_inicio sea menor que hora_fin
        if (isset($data['hora_inicio']) && isset($data['hora_fin'])) {
            if ($data['hora_inicio'] >= $data['hora_fin']) {
                throw new \InvalidArgumentException('La hora de inicio debe ser anterior a la hora de fin');
            }
        }

        return $this->partidoRepository->create($data);
    }

    public function update(int $id, array $data): Partido
    {
        // Validar que hora_inicio sea menor que hora_fin
        if (isset($data['hora_inicio']) && isset($data['hora_fin'])) {
            if ($data['hora_inicio'] >= $data['hora_fin']) {
                throw new \InvalidArgumentException('La hora de inicio debe ser anterior a la hora de fin');
            }
        }

        $this->partidoRepository->update($id, $data);
        return $this->partidoRepository->findOrFail($id);
    }

    public function delete(int $id): bool
    {
        return $this->partidoRepository->delete($id);
    }
}

