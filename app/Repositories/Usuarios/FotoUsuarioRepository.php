<?php

namespace App\Repositories\Usuarios;

use App\Models\Usuario\FotoUsuario;
use App\Repositories\Usuarios\Contracts\FotoUsuarioRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class FotoUsuarioRepository implements FotoUsuarioRepositoryInterface
{
    public function __construct(
        private readonly FotoUsuario $model
    ) {
    }

    public function all(array $with = []): Collection
    {
        return $this->model->with($with)->get();
    }

    public function find(int $id, array $with = []): ?FotoUsuario
    {
        return $this->model->with($with)->find($id);
    }

    public function findOrFail(int $id, array $with = []): FotoUsuario
    {
        return $this->model->with($with)->findOrFail($id);
    }

    public function findByUsuario(int $usuarioId, array $with = []): Collection
    {
        return $this->model->with($with)->where('usuario_id', $usuarioId)->get();
    }

    public function findPrincipalByUsuario(int $usuarioId, array $with = []): ?FotoUsuario
    {
        return $this->model->with($with)
            ->where('usuario_id', $usuarioId)
            ->where('es_principal', true)
            ->first();
    }

    public function create(array $data): FotoUsuario
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): bool
    {
        $foto = $this->findOrFail($id);
        return $foto->update($data);
    }

    public function delete(int $id): bool
    {
        $foto = $this->findOrFail($id);
        return $foto->delete();
    }

    public function marcarComoPrincipal(int $id, int $usuarioId): bool
    {
        return DB::transaction(function () use ($id, $usuarioId) {
            // Desmarcar todas las fotos del usuario como principales
            $this->model->where('usuario_id', $usuarioId)
                ->update(['es_principal' => false]);

            // Marcar la foto seleccionada como principal
            $foto = $this->findOrFail($id);
            return $foto->update(['es_principal' => true]);
        });
    }
}

