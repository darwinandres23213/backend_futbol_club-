<?php

namespace App\Repositories\Usuarios;

use App\Models\Usuario\Acudiente;
use App\Repositories\Usuarios\Contracts\AcudienteRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class AcudienteRepository implements AcudienteRepositoryInterface
{
    public function __construct(
        private readonly Acudiente $model
    ) {
    }

    public function all(array $with = []): Collection
    {
        return $this->model->with($with)->get();
    }

    public function find(int $id, array $with = []): ?Acudiente
    {
        return $this->model->with($with)->find($id);
    }

    public function findOrFail(int $id, array $with = []): Acudiente
    {
        return $this->model->with($with)->findOrFail($id);
    }

    public function findByUsuario(int $usuarioId, array $with = []): ?Acudiente
    {
        return $this->model->with($with)->where('usuario_id', $usuarioId)->first();
    }

    public function create(array $data): Acudiente
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): bool
    {
        $acudiente = $this->findOrFail($id);
        return $acudiente->update($data);
    }

    public function delete(int $id): bool
    {
        $acudiente = $this->findOrFail($id);
        return $acudiente->delete();
    }
}

