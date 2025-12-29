<?php

namespace App\Services\Usuarios;

use App\Models\Usuario\Acudiente;
use App\Repositories\Usuarios\Contracts\AcudienteRepositoryInterface;
use App\Services\Usuarios\Contracts\AcudienteServiceInterface;
use Illuminate\Database\Eloquent\Collection;

class AcudienteService implements AcudienteServiceInterface
{
    public function __construct(
        private readonly AcudienteRepositoryInterface $acudienteRepository
    ) {
    }

    public function getAll(array $with = []): Collection
    {
        return $this->acudienteRepository->all($with);
    }

    public function getById(int $id, array $with = []): Acudiente
    {
        return $this->acudienteRepository->findOrFail($id, $with);
    }

    public function getByUsuario(int $usuarioId, array $with = []): ?Acudiente
    {
        return $this->acudienteRepository->findByUsuario($usuarioId, $with);
    }

    public function create(array $data): Acudiente
    {
        return $this->acudienteRepository->create($data);
    }

    public function update(int $id, array $data): Acudiente
    {
        $this->acudienteRepository->update($id, $data);
        return $this->acudienteRepository->findOrFail($id);
    }

    public function delete(int $id): bool
    {
        return $this->acudienteRepository->delete($id);
    }
}

