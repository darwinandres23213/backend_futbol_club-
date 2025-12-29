<?php

namespace App\Services\Inventario\Contracts;

use App\Models\Inventario\CategoriaInventario;
use Illuminate\Database\Eloquent\Collection;

interface CategoriaInventarioServiceInterface
{
    /**
     * Obtener todas las categorías de inventario
     */
    public function getAll(array $with = []): Collection;

    /**
     * Obtener categoría por ID
     */
    public function getById(int $id, array $with = []): CategoriaInventario;

    /**
     * Crear una nueva categoría
     */
    public function create(array $data): CategoriaInventario;

    /**
     * Actualizar una categoría
     */
    public function update(int $id, array $data): CategoriaInventario;

    /**
     * Eliminar una categoría
     */
    public function delete(int $id): bool;
}

