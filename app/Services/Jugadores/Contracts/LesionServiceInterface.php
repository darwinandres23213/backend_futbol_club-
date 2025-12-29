<?php

namespace App\Services\Jugadores\Contracts;

use App\Models\Jugador\Lesion;
use Illuminate\Database\Eloquent\Collection;

interface LesionServiceInterface
{
    /**
     * Obtener todas las lesiones
     */
    public function getAll(array $with = []): Collection;

    /**
     * Obtener lesión por ID
     */
    public function getById(int $id, array $with = []): Lesion;

    /**
     * Obtener lesiones por jugador
     */
    public function getByJugador(int $jugadorId, array $with = []): Collection;

    /**
     * Obtener lesiones activas por jugador
     */
    public function getActivasByJugador(int $jugadorId, array $with = []): Collection;

    /**
     * Obtener lesiones por estado
     */
    public function getByEstado(string $estado, array $with = []): Collection;

    /**
     * Obtener lesiones por gravedad
     */
    public function getByGravedad(string $gravedad, array $with = []): Collection;

    /**
     * Crear una nueva lesión
     */
    public function create(array $data): Lesion;

    /**
     * Actualizar una lesión
     */
    public function update(int $id, array $data): Lesion;

    /**
     * Eliminar una lesión
     */
    public function delete(int $id): bool;
}

