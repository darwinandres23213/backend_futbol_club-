<?php

namespace App\Services\Categorias\Contracts;

use App\Models\Categoria\Categoria;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface CategoriaServiceInterface
{
    /**
     * Obtener todas las categorías
     */
    public function getAll(array $with = []): Collection;

    /**
     * Obtener categorías paginadas
     */
    public function getPaginated(int $perPage = 15, array $with = []): LengthAwarePaginator;

    /**
     * Obtener categoría por ID
     */
    public function getById(int $id, array $with = []): Categoria;

    /**
     * Obtener categoría por edad
     */
    public function getByEdad(int $edad, array $with = []): ?Categoria;

    /**
     * Crear una nueva categoría
     */
    public function create(array $data): Categoria;

    /**
     * Actualizar una categoría
     */
    public function update(int $id, array $data): Categoria;

    /**
     * Eliminar una categoría
     */
    public function delete(int $id): bool;
}

