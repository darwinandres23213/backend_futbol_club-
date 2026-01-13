<?php

namespace App\Services\Partidos;

use App\Models\Partido\Alineacion;
use App\Repositories\Partidos\Contracts\AlineacionRepositoryInterface;
use App\Services\Partidos\Contracts\AlineacionServiceInterface;
use Illuminate\Database\Eloquent\Collection;

class AlineacionService implements AlineacionServiceInterface
{
    public function __construct(
        private readonly AlineacionRepositoryInterface $alineacionRepository
    ) {
    }

    public function getAll(array $with = []): Collection
    {
        $defaultWith = ['partido', 'jugador'];
        $with = array_merge($defaultWith, $with);
        return $this->alineacionRepository->all($with);
    }

    public function getById(int $id, array $with = []): Alineacion
    {
        $defaultWith = ['partido', 'jugador'];
        $with = array_merge($defaultWith, $with);
        return $this->alineacionRepository->findOrFail($id, $with);
    }

    public function getByPartido(int $partidoId, array $with = []): Collection
    {
        $defaultWith = ['partido', 'jugador'];
        $with = array_merge($defaultWith, $with);
        return $this->alineacionRepository->findByPartido($partidoId, $with);
    }

    public function getByJugador(int $jugadorId, array $with = []): Collection
    {
        return $this->alineacionRepository->findByJugador($jugadorId, $with);
    }

    public function create(array $data): Alineacion
    {
        // Validar que los valores no sean negativos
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

        return $this->alineacionRepository->create($data);
    }

    public function update(int $id, array $data): Alineacion
    {
        // Validar que los valores no sean negativos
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

        $this->alineacionRepository->update($id, $data);
        return $this->alineacionRepository->findOrFail($id);
    }

    public function delete(int $id): bool
    {
        return $this->alineacionRepository->delete($id);
    }
}

