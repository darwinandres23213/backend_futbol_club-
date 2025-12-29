<?php

namespace App\Services\Equipos\Contracts;

use App\Models\Equipo\Equipo;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface EquipoServiceInterface
{
    /**
     * Obtener todos los equipos
     */
    public function getAll(array $with = []): Collection;

    /**
     * Obtener equipos paginados
     */
    public function getPaginated(int $perPage = 15, array $with = []): LengthAwarePaginator;

    /**
     * Obtener equipo por ID
     */
    public function getById(int $id, array $with = []): Equipo;

    /**
     * Obtener equipos por categoría
     */
    public function getByCategoria(int $categoriaId, array $with = []): Collection;

    /**
     * Obtener equipos por entrenador
     */
    public function getByEntrenador(int $entrenadorId, array $with = []): Collection;

    /**
     * Crear un nuevo equipo
     */
    public function create(array $data): Equipo;

    /**
     * Actualizar un equipo
     */
    public function update(int $id, array $data): Equipo;

    /**
     * Eliminar un equipo
     */
    public function delete(int $id): bool;

    /**
     * Buscar equipos con filtros
     */
    public function search(array $filters, array $with = []): Collection;
}

