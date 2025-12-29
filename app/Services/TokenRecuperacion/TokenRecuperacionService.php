<?php

namespace App\Services\TokenRecuperacion;

use App\Models\TokenRecuperacion\TokenRecuperacion;
use App\Repositories\TokenRecuperacion\Contracts\TokenRecuperacionRepositoryInterface;
use App\Services\TokenRecuperacion\Contracts\TokenRecuperacionServiceInterface;
use Illuminate\Database\Eloquent\Collection;
use Carbon\Carbon;
use Illuminate\Support\Str;

class TokenRecuperacionService implements TokenRecuperacionServiceInterface
{
    public function __construct(
        private readonly TokenRecuperacionRepositoryInterface $tokenRecuperacionRepository
    ) {
    }

    public function getAll(array $with = []): Collection
    {
        return $this->tokenRecuperacionRepository->all($with);
    }

    public function getById(int $id, array $with = []): TokenRecuperacion
    {
        return $this->tokenRecuperacionRepository->findOrFail($id, $with);
    }

    public function getByToken(string $token, array $with = []): ?TokenRecuperacion
    {
        return $this->tokenRecuperacionRepository->findByToken($token, $with);
    }

    public function getByUsuario(int $usuarioId, array $with = []): Collection
    {
        return $this->tokenRecuperacionRepository->findByUsuario($usuarioId, $with);
    }

    public function getTokenValido(string $token, array $with = []): ?TokenRecuperacion
    {
        return $this->tokenRecuperacionRepository->findTokenValido($token, $with);
    }

    public function getExpirados(array $with = []): Collection
    {
        return $this->tokenRecuperacionRepository->findExpirados($with);
    }

    public function marcarComoUsado(int $id): TokenRecuperacion
    {
        $this->tokenRecuperacionRepository->marcarComoUsado($id);
        return $this->tokenRecuperacionRepository->findOrFail($id);
    }

    public function eliminarExpirados(): int
    {
        return $this->tokenRecuperacionRepository->eliminarExpirados();
    }

    public function create(array $data): TokenRecuperacion
    {
        // Generar token si no está presente
        if (!isset($data['token'])) {
            $data['token'] = Str::random(64);
        }

        // Establecer fecha_creacion si no está presente
        if (!isset($data['fecha_creacion'])) {
            $data['fecha_creacion'] = Carbon::now();
        }

        // Establecer expira_en si no está presente (por defecto 24 horas)
        if (!isset($data['expira_en'])) {
            $data['expira_en'] = Carbon::now()->addHours(24);
        }

        // Establecer usado como false por defecto
        if (!isset($data['usado'])) {
            $data['usado'] = false;
        }

        return $this->tokenRecuperacionRepository->create($data);
    }

    public function update(int $id, array $data): TokenRecuperacion
    {
        $this->tokenRecuperacionRepository->update($id, $data);
        return $this->tokenRecuperacionRepository->findOrFail($id);
    }

    public function delete(int $id): bool
    {
        return $this->tokenRecuperacionRepository->delete($id);
    }
}

