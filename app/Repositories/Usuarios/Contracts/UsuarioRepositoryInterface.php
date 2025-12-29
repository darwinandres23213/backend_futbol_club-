<?php

namespace App\Repositories\Usuarios\Contracts;

use App\Models\Usuario\Usuario;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface UsuarioRepositoryInterface
{
    /**
     * Obtener todos los usuarios
     */
    public function all(array $with = []): Collection;

    /**
     * Obtener usuarios paginados
     */
    public function paginate(int $perPage = 15, array $with = []): LengthAwarePaginator;

    /**
     * Buscar usuario por ID
     */
    public function find(int $id, array $with = []): ?Usuario;

    /**
     * Buscar usuario por ID o lanzar excepción
     */
    public function findOrFail(int $id, array $with = []): Usuario;

    /**
     * Buscar usuario por email
     */
    public function findByEmail(string $email, array $with = []): ?Usuario;

    /**
     * Buscar usuarios por rol
     */
    public function findByRol(string $rol, array $with = []): Collection;

    /**
     * Crear un nuevo usuario
     */
    public function create(array $data): Usuario;

    /**
     * Actualizar un usuario
     */
    public function update(int $id, array $data): bool;

    /**
     * Eliminar un usuario
     */
    public function delete(int $id): bool;

    /**
     * Buscar usuarios con filtros
     */
    public function search(array $filters, array $with = []): Collection;
}

