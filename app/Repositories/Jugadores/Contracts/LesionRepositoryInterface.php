<?php

namespace App\Repositories\Jugadores\Contracts;

use App\Models\Jugador\Lesion;
use Illuminate\Database\Eloquent\Collection;

interface LesionRepositoryInterface
{
    /**
     * Obtener todas las lesiones
     */
    public function all(array $with = []): Collection;

    /**
     * Buscar lesión por ID
     */
    public function find(int $id, array $with = []): ?Lesion;

    /**
     * Buscar lesión por ID o lanzar excepción
     */
    public function findOrFail(int $id, array $with = []): Lesion;

    /**
     * Buscar lesiones por jugador
     */
    public function findByJugador(int $jugadorId, array $with = []): Collection;

    /**
     * Buscar lesiones activas por jugador
     */
    public function findActivasByJugador(int $jugadorId, array $with = []): Collection;

    /**
     * Buscar lesiones por estado
     */
    public function findByEstado(string $estado, array $with = []): Collection;

    /**
     * Buscar lesiones por gravedad
     */
    public function findByGravedad(string $gravedad, array $with = []): Collection;

    /**
     * Crear una nueva lesión
     */
    public function create(array $data): Lesion;

    /**
     * Actualizar una lesión
     */
    public function update(int $id, array $data): bool;

    /**
     * Eliminar una lesión
     */
    public function delete(int $id): bool;
}

