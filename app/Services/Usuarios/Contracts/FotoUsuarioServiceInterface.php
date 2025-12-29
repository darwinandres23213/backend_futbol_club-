<?php

namespace App\Services\Usuarios\Contracts;

use App\Models\Usuario\FotoUsuario;
use Illuminate\Database\Eloquent\Collection;

interface FotoUsuarioServiceInterface
{
    /**
     * Obtener todas las fotos de usuario
     */
    public function getAll(array $with = []): Collection;

    /**
     * Obtener foto por ID
     */
    public function getById(int $id, array $with = []): FotoUsuario;

    /**
     * Obtener fotos por usuario
     */
    public function getByUsuario(int $usuarioId, array $with = []): Collection;

    /**
     * Obtener foto principal de un usuario
     */
    public function getPrincipalByUsuario(int $usuarioId, array $with = []): ?FotoUsuario;

    /**
     * Crear una nueva foto
     */
    public function create(array $data): FotoUsuario;

    /**
     * Actualizar una foto
     */
    public function update(int $id, array $data): FotoUsuario;

    /**
     * Eliminar una foto
     */
    public function delete(int $id): bool;

    /**
     * Marcar una foto como principal
     */
    public function marcarComoPrincipal(int $id, int $usuarioId): FotoUsuario;
}

