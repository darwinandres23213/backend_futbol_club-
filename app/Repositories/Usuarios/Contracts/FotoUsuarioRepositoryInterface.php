<?php

namespace App\Repositories\Usuarios\Contracts;

use App\Models\Usuario\FotoUsuario;
use Illuminate\Database\Eloquent\Collection;

interface FotoUsuarioRepositoryInterface
{
    /**
     * Obtener todas las fotos de usuario
     */
    public function all(array $with = []): Collection;

    /**
     * Buscar foto por ID
     */
    public function find(int $id, array $with = []): ?FotoUsuario;

    /**
     * Buscar foto por ID o lanzar excepción
     */
    public function findOrFail(int $id, array $with = []): FotoUsuario;

    /**
     * Buscar fotos por usuario
     */
    public function findByUsuario(int $usuarioId, array $with = []): Collection;

    /**
     * Buscar foto principal de un usuario
     */
    public function findPrincipalByUsuario(int $usuarioId, array $with = []): ?FotoUsuario;

    /**
     * Crear una nueva foto
     */
    public function create(array $data): FotoUsuario;

    /**
     * Actualizar una foto
     */
    public function update(int $id, array $data): bool;

    /**
     * Eliminar una foto
     */
    public function delete(int $id): bool;

    /**
     * Marcar una foto como principal y desmarcar las demás del usuario
     */
    public function marcarComoPrincipal(int $id, int $usuarioId): bool;
}

