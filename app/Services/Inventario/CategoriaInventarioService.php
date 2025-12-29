<?php

namespace App\Services\Inventario;

use App\Models\Inventario\CategoriaInventario;
use App\Repositories\Inventario\Contracts\CategoriaInventarioRepositoryInterface;
use App\Services\Inventario\Contracts\CategoriaInventarioServiceInterface;
use Illuminate\Database\Eloquent\Collection;

class CategoriaInventarioService implements CategoriaInventarioServiceInterface
{
    public function __construct(
        private readonly CategoriaInventarioRepositoryInterface $categoriaInventarioRepository
    ) {
    }

    public function getAll(array $with = []): Collection
    {
        return $this->categoriaInventarioRepository->all($with);
    }

    public function getById(int $id, array $with = []): CategoriaInventario
    {
        return $this->categoriaInventarioRepository->findOrFail($id, $with);
    }

    public function create(array $data): CategoriaInventario
    {
        return $this->categoriaInventarioRepository->create($data);
    }

    public function update(int $id, array $data): CategoriaInventario
    {
        $this->categoriaInventarioRepository->update($id, $data);
        return $this->categoriaInventarioRepository->findOrFail($id);
    }

    public function delete(int $id): bool
    {
        return $this->categoriaInventarioRepository->delete($id);
    }
}

