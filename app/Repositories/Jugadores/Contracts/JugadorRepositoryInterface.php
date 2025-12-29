<?php

namespace App\Repositories\Jugadores\Contracts;

use App\Models\Jugador\Jugador;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface JugadorRepositoryInterface
{
    /**
     * Obtener todos los jugadores
     */
    public function all(array $with = []): Collection;

    /**
     * Obtener jugadores paginados
     */
    public function paginate(int $perPage = 15, array $with = []): LengthAwarePaginator;

    /**
     * Buscar jugador por ID
     */
    public function find(int $id, array $with = []): ?Jugador;

    /**
     * Buscar jugador por ID o lanzar excepción
     */
    public function findOrFail(int $id, array $with = []): Jugador;

    /**
     * Buscar jugadores por equipo
     */
    public function findByEquipo(int $equipoId, array $with = []): Collection;

    /**
     * Buscar jugadores por acudiente
     */
    public function findByAcudiente(int $acudienteId, array $with = []): Collection;

    /**
     * Buscar jugadores por estado
     */
    public function findByEstado(string $estado, array $with = []): Collection;

    /**
     * Buscar jugadores por posición
     */
    public function findByPosicion(string $posicion, array $with = []): Collection;

    /**
     * Crear un nuevo jugador
     */
    public function create(array $data): Jugador;

    /**
     * Actualizar un jugador
     */
    public function update(int $id, array $data): bool;

    /**
     * Eliminar un jugador
     */
    public function delete(int $id): bool;

    /**
     * Buscar jugadores con filtros
     */
    public function search(array $filters, array $with = []): Collection;
}

