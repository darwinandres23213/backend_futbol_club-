<?php

namespace App\Services\Partidos;

use App\Models\Partido\DetallePartido;
use App\Repositories\Partidos\Contracts\DetallePartidoRepositoryInterface;
use App\Services\Partidos\Contracts\DetallePartidoServiceInterface;
use Illuminate\Database\Eloquent\Collection;

class DetallePartidoService implements DetallePartidoServiceInterface
{
    public function __construct(
        private readonly DetallePartidoRepositoryInterface $detallePartidoRepository
    ) {
    }

    public function getAll(array $with = []): Collection
    {
        $defaultWith = ['partido', 'equipo'];
        $with = array_merge($defaultWith, $with);
        return $this->detallePartidoRepository->all($with);
    }

    public function getById(int $id, array $with = []): DetallePartido
    {
        $defaultWith = ['partido', 'equipo'];
        $with = array_merge($defaultWith, $with);
        return $this->detallePartidoRepository->findOrFail($id, $with);
    }

    public function getByPartido(int $partidoId, array $with = []): Collection
    {
        $defaultWith = ['partido', 'equipo'];
        $with = array_merge($defaultWith, $with);
        return $this->detallePartidoRepository->findByPartido($partidoId, $with);
    }

    public function getByEquipo(int $equipoId, array $with = []): Collection
    {
        return $this->detallePartidoRepository->findByEquipo($equipoId, $with);
    }

    public function create(array $data): DetallePartido
    {
        // Validar que los goles no sean negativos
        if (isset($data['goles_local']) && $data['goles_local'] < 0) {
            throw new \InvalidArgumentException('Los goles locales no pueden ser negativos');
        }

        if (isset($data['goles_visitante']) && $data['goles_visitante'] < 0) {
            throw new \InvalidArgumentException('Los goles visitantes no pueden ser negativos');
        }

        return $this->detallePartidoRepository->create($data);
    }

    public function update(int $id, array $data): DetallePartido
    {
        // Validar que los goles no sean negativos
        if (isset($data['goles_local']) && $data['goles_local'] < 0) {
            throw new \InvalidArgumentException('Los goles locales no pueden ser negativos');
        }

        if (isset($data['goles_visitante']) && $data['goles_visitante'] < 0) {
            throw new \InvalidArgumentException('Los goles visitantes no pueden ser negativos');
        }

        $this->detallePartidoRepository->update($id, $data);
        return $this->detallePartidoRepository->findOrFail($id);
    }

    public function delete(int $id): bool
    {
        return $this->detallePartidoRepository->delete($id);
    }
}

