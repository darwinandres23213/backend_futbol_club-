<?php

namespace App\Repositories\Usuarios;

use App\Models\Usuario\Entrenador;
use App\Repositories\Usuarios\Contracts\EntrenadorRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class EntrenadorRepository implements EntrenadorRepositoryInterface
{
    public function __construct(
        private readonly Entrenador $model
    ) {
    }

    public function all(array $with = []): Collection
    {
        return $this->model->with($with)->get();
    }

    public function find(int $id, array $with = []): ?Entrenador
    {
        return $this->model->with($with)->find($id);
    }

    public function findOrFail(int $id, array $with = []): Entrenador
    {
        return $this->model->with($with)->findOrFail($id);
    }

    public function findByUsuario(int $usuarioId, array $with = []): ?Entrenador
    {
        return $this->model->with($with)->where('usuario_id', $usuarioId)->first();
    }

    public function findByLicencia(string $licencia, array $with = []): ?Entrenador
    {
        return $this->model->with($with)->where('licencia', $licencia)->first();
    }

    public function create(array $data): Entrenador
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): bool
    {
        $entrenador = $this->findOrFail($id);
        return $entrenador->update($data);
    }

    public function delete(int $id): bool
    {
        $entrenador = $this->findOrFail($id);
        return $entrenador->delete();
    }
}

