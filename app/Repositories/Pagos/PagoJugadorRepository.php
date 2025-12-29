<?php

namespace App\Repositories\Pagos;

use App\Models\Pago\PagoJugador;
use App\Repositories\Pagos\Contracts\PagoJugadorRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class PagoJugadorRepository implements PagoJugadorRepositoryInterface
{
    public function __construct(
        private readonly PagoJugador $model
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

    public function find(int $id, array $with = []): ?PagoJugador
    {
        return $this->model->with($with)->find($id);
    }

    public function findOrFail(int $id, array $with = []): PagoJugador
    {
        return $this->model->with($with)->findOrFail($id);
    }

    public function findByJugador(int $jugadorId, array $with = []): Collection
    {
        return $this->model->with($with)->where('jugador_id', $jugadorId)->get();
    }

    public function findByCuota(int $cuotaId, array $with = []): Collection
    {
        return $this->model->with($with)->where('cuota_id', $cuotaId)->get();
    }

    public function findByMesAnio(int $mes, int $anio, array $with = []): Collection
    {
        return $this->model->with($with)
            ->where('mes', $mes)
            ->where('anio', $anio)
            ->get();
    }

    public function findByJugadorMesAnio(int $jugadorId, int $mes, int $anio, array $with = []): ?PagoJugador
    {
        return $this->model->with($with)
            ->where('jugador_id', $jugadorId)
            ->where('mes', $mes)
            ->where('anio', $anio)
            ->first();
    }

    public function findByEstado(string $estado, array $with = []): Collection
    {
        return $this->model->with($with)->where('estado', $estado)->get();
    }

    public function create(array $data): PagoJugador
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): bool
    {
        $pago = $this->findOrFail($id);
        return $pago->update($data);
    }

    public function delete(int $id): bool
    {
        $pago = $this->findOrFail($id);
        return $pago->delete();
    }

    public function search(array $filters, array $with = []): Collection
    {
        $query = $this->model->with($with);

        if (isset($filters['jugador_id'])) {
            $query->where('jugador_id', $filters['jugador_id']);
        }

        if (isset($filters['cuota_id'])) {
            $query->where('cuota_id', $filters['cuota_id']);
        }

        if (isset($filters['mes'])) {
            $query->where('mes', $filters['mes']);
        }

        if (isset($filters['anio'])) {
            $query->where('anio', $filters['anio']);
        }

        if (isset($filters['estado'])) {
            $query->where('estado', $filters['estado']);
        }

        if (isset($filters['fecha_desde'])) {
            $query->where('fecha_pago', '>=', $filters['fecha_desde']);
        }

        if (isset($filters['fecha_hasta'])) {
            $query->where('fecha_pago', '<=', $filters['fecha_hasta']);
        }

        return $query->get();
    }
}

