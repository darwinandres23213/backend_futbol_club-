<?php

namespace App\Repositories\Categorias;

use App\Models\Categoria\Categoria;
use App\Repositories\Categorias\Contracts\CategoriaRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class CategoriaRepository implements CategoriaRepositoryInterface
{
    public function __construct(
        private readonly Categoria $model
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

    public function find(int $id, array $with = []): ?Categoria
    {
        return $this->model->with($with)->find($id);
    }

    public function findOrFail(int $id, array $with = []): Categoria
    {
        return $this->model->with($with)->findOrFail($id);
    }

    public function findByEdad(int $edad, array $with = []): ?Categoria
    {
        return $this->model->with($with)
            ->where('edad_min', '<=', $edad)
            ->where('edad_max', '>=', $edad)
            ->first();
    }

    public function create(array $data): Categoria
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): bool
    {
        $categoria = $this->findOrFail($id);
        return $categoria->update($data);
    }

    public function delete(int $id): bool
    {
        $categoria = $this->findOrFail($id);
        return $categoria->delete();
    }
}

