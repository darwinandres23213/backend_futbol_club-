<?php

namespace App\Services\Jugadores;

use App\Models\Jugador\Jugador;
use App\Repositories\Jugadores\Contracts\JugadorRepositoryInterface;
use App\Services\Jugadores\Contracts\JugadorServiceInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Carbon\Carbon;

class JugadorService implements JugadorServiceInterface
{
    public function __construct(
        private readonly JugadorRepositoryInterface $jugadorRepository
    ) {
    }

    public function getAll(array $with = []): Collection
    {
        return $this->jugadorRepository->all($with);
    }

    public function getPaginated(int $perPage = 15, array $with = []): LengthAwarePaginator
    {
        return $this->jugadorRepository->paginate($perPage, $with);
    }

    public function getById(int $id, array $with = []): Jugador
    {
        return $this->jugadorRepository->findOrFail($id, $with);
    }

    public function getByEquipo(int $equipoId, array $with = []): Collection
    {
        return $this->jugadorRepository->findByEquipo($equipoId, $with);
    }

    public function getByAcudiente(int $acudienteId, array $with = []): Collection
    {
        return $this->jugadorRepository->findByAcudiente($acudienteId, $with);
    }

    public function getByEstado(string $estado, array $with = []): Collection
    {
        return $this->jugadorRepository->findByEstado($estado, $with);
    }

    public function getByPosicion(string $posicion, array $with = []): Collection
    {
        return $this->jugadorRepository->findByPosicion($posicion, $with);
    }

    public function create(array $data): Jugador
    {
        // Calcular edad si se proporciona fecha_nacimiento
        if (isset($data['fecha_nacimiento'])) {
            $fechaNacimiento = Carbon::parse($data['fecha_nacimiento']);
            $data['edad'] = $fechaNacimiento->age;
        }

        return $this->jugadorRepository->create($data);
    }

    public function update(int $id, array $data): Jugador
    {
        // Recalcular edad si se actualiza fecha_nacimiento
        if (isset($data['fecha_nacimiento'])) {
            $fechaNacimiento = Carbon::parse($data['fecha_nacimiento']);
            $data['edad'] = $fechaNacimiento->age;
        } elseif (!isset($data['edad'])) {
            // Si no se envía fecha_nacimiento ni edad, recalcular desde la fecha existente
            $jugador = $this->jugadorRepository->findOrFail($id);
            if ($jugador->fecha_nacimiento) {
                $fechaNacimiento = Carbon::parse($jugador->fecha_nacimiento);
                $data['edad'] = $fechaNacimiento->age;
            }
        }

        $this->jugadorRepository->update($id, $data);
        return $this->jugadorRepository->findOrFail($id);
    }

    public function delete(int $id): bool
    {
        return $this->jugadorRepository->delete($id);
    }

    public function search(array $filters, array $with = []): Collection
    {
        return $this->jugadorRepository->search($filters, $with);
    }
}

