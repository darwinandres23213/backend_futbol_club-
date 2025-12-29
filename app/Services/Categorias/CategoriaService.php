<?php

namespace App\Services\Categorias;

use App\Models\Categoria\Categoria;
use App\Repositories\Categorias\Contracts\CategoriaRepositoryInterface;
use App\Services\Categorias\Contracts\CategoriaServiceInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class CategoriaService implements CategoriaServiceInterface
{
    public function __construct(
        private readonly CategoriaRepositoryInterface $categoriaRepository
    ) {
    }

    public function getAll(array $with = []): Collection
    {
        return $this->categoriaRepository->all($with);
    }

    public function getPaginated(int $perPage = 15, array $with = []): LengthAwarePaginator
    {
        return $this->categoriaRepository->paginate($perPage, $with);
    }

    public function getById(int $id, array $with = []): Categoria
    {
        return $this->categoriaRepository->findOrFail($id, $with);
    }

    public function getByEdad(int $edad, array $with = []): ?Categoria
    {
        return $this->categoriaRepository->findByEdad($edad, $with);
    }

    public function create(array $data): Categoria
    {
        // Validar que edad_min sea menor que edad_max
        if (isset($data['edad_min']) && isset($data['edad_max'])) {
            if ($data['edad_min'] >= $data['edad_max']) {
                throw new \InvalidArgumentException('La edad mínima debe ser menor que la edad máxima');
            }
        }

        return $this->categoriaRepository->create($data);
    }

    public function update(int $id, array $data): Categoria
    {
        // Validar que edad_min sea menor que edad_max
        if (isset($data['edad_min']) && isset($data['edad_max'])) {
            if ($data['edad_min'] >= $data['edad_max']) {
                throw new \InvalidArgumentException('La edad mínima debe ser menor que la edad máxima');
            }
        }

        $this->categoriaRepository->update($id, $data);
        return $this->categoriaRepository->findOrFail($id);
    }

    public function delete(int $id): bool
    {
        return $this->categoriaRepository->delete($id);
    }
}

