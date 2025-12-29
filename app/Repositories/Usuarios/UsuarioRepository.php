<?php

namespace App\Repositories\Usuarios;

use App\Models\Usuario\Usuario;
use App\Repositories\Usuarios\Contracts\UsuarioRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class UsuarioRepository implements UsuarioRepositoryInterface
{
    public function __construct(
        private readonly Usuario $model
    ) {
    }

    public function all(array $with = []): Collection
    {
        return $this->model->with($with)->get();
    }

    public function paginate(int $perPage = 15, array $with = []): LengthAwarePaginator
    {
        return $this->model->with($with)->paginate($perPage);
    }

    public function find(int $id, array $with = []): ?Usuario
    {
        return $this->model->with($with)->find($id);
    }

    public function findOrFail(int $id, array $with = []): Usuario
    {
        return $this->model->with($with)->findOrFail($id);
    }

    public function findByEmail(string $email, array $with = []): ?Usuario
    {
        return $this->model->with($with)->where('email', $email)->first();
    }

    public function findByRol(string $rol, array $with = []): Collection
    {
        return $this->model->with($with)->where('rol', $rol)->get();
    }

    public function create(array $data): Usuario
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): bool
    {
        $usuario = $this->findOrFail($id);
        return $usuario->update($data);
    }

    public function delete(int $id): bool
    {
        $usuario = $this->findOrFail($id);
        return $usuario->delete();
    }

    public function search(array $filters, array $with = []): Collection
    {
        $query = $this->model->with($with);

        if (isset($filters['nombre'])) {
            $query->where('nombre', 'like', '%' . $filters['nombre'] . '%');
        }

        if (isset($filters['email'])) {
            $query->where('email', 'like', '%' . $filters['email'] . '%');
        }

        if (isset($filters['rol'])) {
            $query->where('rol', $filters['rol']);
        }

        if (isset($filters['telefono'])) {
            $query->where('telefono', 'like', '%' . $filters['telefono'] . '%');
        }

        return $query->get();
    }
}

