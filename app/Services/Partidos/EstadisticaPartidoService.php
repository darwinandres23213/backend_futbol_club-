<?php

namespace App\Services\Partidos;

use App\Models\Partido\EstadisticaPartido;
use App\Repositories\Partidos\Contracts\EstadisticaPartidoRepositoryInterface;
use App\Services\Partidos\Contracts\EstadisticaPartidoServiceInterface;
use Illuminate\Database\Eloquent\Collection;
use Carbon\Carbon;

class EstadisticaPartidoService implements EstadisticaPartidoServiceInterface
{
    public function __construct(
        private readonly EstadisticaPartidoRepositoryInterface $estadisticaPartidoRepository
    ) {
    }

    public function getAll(array $with = []): Collection
    {
        $defaultWith = ['partido', 'jugador'];
        $with = array_merge($defaultWith, $with);
        return $this->estadisticaPartidoRepository->all($with);
    }

    public function getById(int $id, array $with = []): EstadisticaPartido
    {
        $defaultWith = ['partido', 'jugador'];
        $with = array_merge($defaultWith, $with);
        return $this->estadisticaPartidoRepository->findOrFail($id, $with);
    }

    public function getByPartido(int $partidoId, array $with = []): Collection
    {
        $defaultWith = ['partido', 'jugador'];
        $with = array_merge($defaultWith, $with);
        return $this->estadisticaPartidoRepository->findByPartido($partidoId, $with);
    }

    public function getByJugador(int $jugadorId, array $with = []): Collection
    {
        $defaultWith = ['partido', 'jugador'];
        $with = array_merge($defaultWith, $with);
        return $this->estadisticaPartidoRepository->findByJugador($jugadorId, $with);
    }

    public function getByJugadorRangoFechas(int $jugadorId, ?Carbon $fechaInicio = null, ?Carbon $fechaFin = null, array $with = []): Collection
    {
        if ($fechaInicio && $fechaFin && $fechaInicio->greaterThan($fechaFin)) {
            throw new \InvalidArgumentException('La fecha de inicio debe ser anterior a la fecha de fin');
        }

        $defaultWith = ['partido', 'jugador', 'partido.torneo'];
        $with = array_merge($defaultWith, $with);
        return $this->estadisticaPartidoRepository->findByJugadorRangoFechas($jugadorId, $fechaInicio, $fechaFin, $with);
    }

    public function create(array $data): EstadisticaPartido
    {
        $this->validateNonNegativeValues($data);

        return $this->estadisticaPartidoRepository->create($data);
    }

    public function update(int $id, array $data): EstadisticaPartido
    {
        $this->validateNonNegativeValues($data);

        $this->estadisticaPartidoRepository->update($id, $data);
        return $this->estadisticaPartidoRepository->findOrFail($id);
    }

    private function validateNonNegativeValues(array $data): void
    {
        if (isset($data['goles']) && $data['goles'] < 0) {
            throw new \InvalidArgumentException('Los goles no pueden ser negativos');
        }

        if (isset($data['asistencias']) && $data['asistencias'] < 0) {
            throw new \InvalidArgumentException('Las asistencias no pueden ser negativas');
        }

        if (isset($data['tarjetas_amarillas']) && $data['tarjetas_amarillas'] < 0) {
            throw new \InvalidArgumentException('Las tarjetas amarillas no pueden ser negativas');
        }

        if (isset($data['tarjetas_rojas']) && $data['tarjetas_rojas'] < 0) {
            throw new \InvalidArgumentException('Las tarjetas rojas no pueden ser negativas');
        }
    }

    public function delete(int $id): bool
    {
        return $this->estadisticaPartidoRepository->delete($id);
    }
}

