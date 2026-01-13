<?php

namespace App\Services\Usuarios;

use App\Models\Usuario\Entrenador;
use App\Repositories\Usuarios\Contracts\EntrenadorRepositoryInterface;
use App\Services\Usuarios\Contracts\EntrenadorServiceInterface;
use Illuminate\Database\Eloquent\Collection;

class EntrenadorService implements EntrenadorServiceInterface
{
    public function __construct(
        private readonly EntrenadorRepositoryInterface $entrenadorRepository
    ) {
    }

    public function getAll(array $with = []): Collection
    {
        $defaultWith = ['usuario'];
        $with = array_merge($defaultWith, $with);
        return $this->entrenadorRepository->all($with);
    }

    public function getById(int $id, array $with = []): Entrenador
    {
        $defaultWith = ['usuario'];
        $with = array_merge($defaultWith, $with);
        return $this->entrenadorRepository->findOrFail($id, $with);
    }

    public function getByUsuario(int $usuarioId, array $with = []): ?Entrenador
    {
        $defaultWith = ['usuario'];
        $with = array_merge($defaultWith, $with);
        return $this->entrenadorRepository->findByUsuario($usuarioId, $with);
    }

    public function getByLicencia(string $licencia, array $with = []): ?Entrenador
    {
        $defaultWith = ['usuario'];
        $with = array_merge($defaultWith, $with);
        return $this->entrenadorRepository->findByLicencia($licencia, $with);
    }

    public function create(array $data): Entrenador
    {
        // Validar que años_experiencia no sea negativo
        if (isset($data['años_experiencia']) && $data['años_experiencia'] < 0) {
            throw new \InvalidArgumentException('Los años de experiencia no pueden ser negativos');
        }

        return $this->entrenadorRepository->create($data);
    }

    public function update(int $id, array $data): Entrenador
    {
        // Validar que años_experiencia no sea negativo
        if (isset($data['años_experiencia']) && $data['años_experiencia'] < 0) {
            throw new \InvalidArgumentException('Los años de experiencia no pueden ser negativos');
        }

        $this->entrenadorRepository->update($id, $data);
        return $this->entrenadorRepository->findOrFail($id);
    }

    public function delete(int $id): bool
    {
        return $this->entrenadorRepository->delete($id);
    }
}

