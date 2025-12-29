<?php

namespace App\Services\Usuarios\Contracts;

use App\Models\Usuario\Acudiente;
use Illuminate\Database\Eloquent\Collection;

interface AcudienteServiceInterface
{
    /**
     * Obtener todos los acudientes
     */
    public function getAll(array $with = []): Collection;

    /**
     * Obtener acudiente por ID
     */
    public function getById(int $id, array $with = []): Acudiente;

    /**
     * Obtener acudiente por usuario
     */
    public function getByUsuario(int $usuarioId, array $with = []): ?Acudiente;

    /**
     * Crear un nuevo acudiente
     */
    public function create(array $data): Acudiente;

    /**
     * Actualizar un acudiente
     */
    public function update(int $id, array $data): Acudiente;

    /**
     * Eliminar un acudiente
     */
    public function delete(int $id): bool;
}

