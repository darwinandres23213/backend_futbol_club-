<?php

namespace App\Services\Usuarios\Contracts;

use App\Models\Usuario\Usuario;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface UsuarioServiceInterface
{
    /**
     * Obtener todos los usuarios
     */
    public function getAll(array $with = []): Collection;

    /**
     * Obtener usuarios paginados
     */
    public function getPaginated(int $perPage = 15, array $with = []): LengthAwarePaginator;

    /**
     * Obtener usuario por ID
     */
    public function getById(int $id, array $with = []): Usuario;

    /**
     * Obtener usuario por email
     */
    public function getByEmail(string $email, array $with = []): ?Usuario;

    /**
     * Obtener usuarios por rol
     */
    public function getByRol(string $rol, array $with = []): Collection;

    /**
     * Crear un nuevo usuario
     */
    public function create(array $data): Usuario;

    /**
     * Actualizar un usuario
     */
    public function update(int $id, array $data): Usuario;

    /**
     * Eliminar un usuario
     */
    public function delete(int $id): bool;

    /**
     * Buscar usuarios con filtros
     */
    public function search(array $filters, array $with = []): Collection;
}

