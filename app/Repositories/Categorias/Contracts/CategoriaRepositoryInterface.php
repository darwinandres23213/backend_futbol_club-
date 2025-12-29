<?php

namespace App\Repositories\Categorias\Contracts;

use App\Models\Categoria\Categoria;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface CategoriaRepositoryInterface
{
    /**
     * Obtener todas las categorías
     */
    public function all(array $with = []): Collection;

    /**
     * Obtener categorías paginadas
     */
    public function paginate(int $perPage = 15, array $with = []): LengthAwarePaginator;

    /**
     * Buscar categoría por ID
     */
    public function find(int $id, array $with = []): ?Categoria;

    /**
     * Buscar categoría por ID o lanzar excepción
     */
    public function findOrFail(int $id, array $with = []): Categoria;

    /**
     * Buscar categoría por rango de edad
     */
    public function findByEdad(int $edad, array $with = []): ?Categoria;

    /**
     * Crear una nueva categoría
     */
    public function create(array $data): Categoria;

    /**
     * Actualizar una categoría
     */
    public function update(int $id, array $data): bool;

    /**
     * Eliminar una categoría
     */
    public function delete(int $id): bool;
}

