<?php

namespace App\Services\Usuarios;

use App\Models\Usuario\FotoUsuario;
use App\Repositories\Usuarios\Contracts\FotoUsuarioRepositoryInterface;
use App\Services\Usuarios\Contracts\FotoUsuarioServiceInterface;
use Illuminate\Database\Eloquent\Collection;
use Carbon\Carbon;

class FotoUsuarioService implements FotoUsuarioServiceInterface
{
    public function __construct(
        private readonly FotoUsuarioRepositoryInterface $fotoUsuarioRepository
    ) {
    }

    public function getAll(array $with = []): Collection
    {
        return $this->fotoUsuarioRepository->all($with);
    }

    public function getById(int $id, array $with = []): FotoUsuario
    {
        return $this->fotoUsuarioRepository->findOrFail($id, $with);
    }

    public function getByUsuario(int $usuarioId, array $with = []): Collection
    {
        return $this->fotoUsuarioRepository->findByUsuario($usuarioId, $with);
    }

    public function getPrincipalByUsuario(int $usuarioId, array $with = []): ?FotoUsuario
    {
        return $this->fotoUsuarioRepository->findPrincipalByUsuario($usuarioId, $with);
    }

    public function create(array $data): FotoUsuario
    {
        // Establecer fecha_subida si no está presente
        if (!isset($data['fecha_subida'])) {
            $data['fecha_subida'] = Carbon::now();
        }

        // Establecer es_principal como false por defecto
        if (!isset($data['es_principal'])) {
            $data['es_principal'] = false;
        }

        return $this->fotoUsuarioRepository->create($data);
    }

    public function update(int $id, array $data): FotoUsuario
    {
        $this->fotoUsuarioRepository->update($id, $data);
        return $this->fotoUsuarioRepository->findOrFail($id);
    }

    public function delete(int $id): bool
    {
        return $this->fotoUsuarioRepository->delete($id);
    }

    public function marcarComoPrincipal(int $id, int $usuarioId): FotoUsuario
    {
        $this->fotoUsuarioRepository->marcarComoPrincipal($id, $usuarioId);
        return $this->fotoUsuarioRepository->findOrFail($id);
    }
}

