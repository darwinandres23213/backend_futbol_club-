<?php

namespace App\Repositories\TokenRecuperacion;

use App\Models\TokenRecuperacion\TokenRecuperacion;
use App\Repositories\TokenRecuperacion\Contracts\TokenRecuperacionRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Carbon\Carbon;

class TokenRecuperacionRepository implements TokenRecuperacionRepositoryInterface
{
    public function __construct(
        private readonly TokenRecuperacion $model
    ) {
    }

    public function all(array $with = []): Collection
    {
        return $this->model->with($with)->get();
    }

    public function find(int $id, array $with = []): ?TokenRecuperacion
    {
        return $this->model->with($with)->find($id);
    }

    public function findOrFail(int $id, array $with = []): TokenRecuperacion
    {
        return $this->model->with($with)->findOrFail($id);
    }

    public function findByToken(string $token, array $with = []): ?TokenRecuperacion
    {
        return $this->model->with($with)->where('token', $token)->first();
    }

    public function findByUsuario(int $usuarioId, array $with = []): Collection
    {
        return $this->model->with($with)->where('usuario_id', $usuarioId)->get();
    }

    public function findTokenValido(string $token, array $with = []): ?TokenRecuperacion
    {
        $now = Carbon::now();
        
        return $this->model->with($with)
            ->where('token', $token)
            ->where('usado', false)
            ->where('expira_en', '>=', $now)
            ->first();
    }

    public function findExpirados(array $with = []): Collection
    {
        $now = Carbon::now();
        
        return $this->model->with($with)
            ->where('expira_en', '<', $now)
            ->get();
    }

    public function marcarComoUsado(int $id): bool
    {
        $token = $this->findOrFail($id);
        return $token->update(['usado' => true]);
    }

    public function eliminarExpirados(): int
    {
        $now = Carbon::now();
        
        return $this->model->where('expira_en', '<', $now)->delete();
    }

    public function create(array $data): TokenRecuperacion
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): bool
    {
        $token = $this->findOrFail($id);
        return $token->update($data);
    }

    public function delete(int $id): bool
    {
        $token = $this->findOrFail($id);
        return $token->delete();
    }
}

