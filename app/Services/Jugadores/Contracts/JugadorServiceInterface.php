<?php

namespace App\Services\Jugadores\Contracts;

use App\Models\Jugador\Jugador;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface JugadorServiceInterface
{
    /**
     * Obtener todos los jugadores
     */
    public function getAll(array $with = []): Collection;

    /**
     * Obtener jugadores paginados
     */
    public function getPaginated(int $perPage = 15, array $with = []): LengthAwarePaginator;

    /**
     * Obtener jugador por ID
     */
    public function getById(int $id, array $with = []): Jugador;

    /**
     * Obtener jugadores por equipo
     */
    public function getByEquipo(int $equipoId, array $with = []): Collection;

    /**
     * Obtener jugadores por acudiente
     */
    public function getByAcudiente(int $acudienteId, array $with = []): Collection;

    /**
     * Obtener jugadores por estado
     */
    public function getByEstado(string $estado, array $with = []): Collection;

    /**
     * Obtener jugadores por posición
     */
    public function getByPosicion(string $posicion, array $with = []): Collection;

    /**
     * Crear un nuevo jugador
     */
    public function create(array $data): Jugador;

    /**
     * Actualizar un jugador
     */
    public function update(int $id, array $data): Jugador;

    /**
     * Eliminar un jugador
     */
    public function delete(int $id): bool;

    /**
     * Buscar jugadores con filtros
     */
    public function search(array $filters, array $with = []): Collection;
}

