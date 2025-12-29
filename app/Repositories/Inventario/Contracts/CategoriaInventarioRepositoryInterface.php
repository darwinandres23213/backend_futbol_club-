<?php

namespace App\Repositories\Inventario\Contracts;

use App\Models\Inventario\CategoriaInventario;
use Illuminate\Database\Eloquent\Collection;

interface CategoriaInventarioRepositoryInterface
{
    /**
     * Obtener todas las categorías de inventario
     */
    public function all(array $with = []): Collection;

    /**
     * Buscar categoría por ID
     */
    public function find(int $id, array $with = []): ?CategoriaInventario;

    /**
     * Buscar categoría por ID o lanzar excepción
     */
    public function findOrFail(int $id, array $with = []): CategoriaInventario;

    /**
     * Crear una nueva categoría
     */
    public function create(array $data): CategoriaInventario;

    /**
     * Actualizar una categoría
     */
    public function update(int $id, array $data): bool;

    /**
     * Eliminar una categoría
     */
    public function delete(int $id): bool;
}

