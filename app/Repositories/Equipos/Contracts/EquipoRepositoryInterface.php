<?php

namespace App\Repositories\Equipos\Contracts;

use App\Models\Equipo\Equipo;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface EquipoRepositoryInterface
{
    /**
     * Obtener todos los equipos
     */
    public function all(array $with = []): Collection;

    /**
     * Obtener equipos paginados
     */
    public function paginate(int $perPage = 15, array $with = []): LengthAwarePaginator;

    /**
     * Buscar equipo por ID
     */
    public function find(int $id, array $with = []): ?Equipo;

    /**
     * Buscar equipo por ID o lanzar excepción
     */
    public function findOrFail(int $id, array $with = []): Equipo;

    /**
     * Buscar equipos por categoría
     */
    public function findByCategoria(int $categoriaId, array $with = []): Collection;

    /**
     * Buscar equipos por entrenador
     */
    public function findByEntrenador(int $entrenadorId, array $with = []): Collection;

    /**
     * Crear un nuevo equipo
     */
    public function create(array $data): Equipo;

    /**
     * Actualizar un equipo
     */
    public function update(int $id, array $data): bool;

    /**
     * Eliminar un equipo
     */
    public function delete(int $id): bool;

    /**
     * Buscar equipos con filtros
     */
    public function search(array $filters, array $with = []): Collection;
}

