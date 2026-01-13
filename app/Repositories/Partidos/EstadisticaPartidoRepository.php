<?php

namespace App\Repositories\Partidos;

use App\Models\Partido\EstadisticaPartido;
use App\Repositories\Partidos\Contracts\EstadisticaPartidoRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Carbon\Carbon;

class EstadisticaPartidoRepository implements EstadisticaPartidoRepositoryInterface
{
    public function __construct(
        private readonly EstadisticaPartido $model
    ) {
    }

    public function all(array $with = []): Collection
    {
        return $this->model->with($with)->get();
    }

    public function find(int $id, array $with = []): ?EstadisticaPartido
    {
        return $this->model->with($with)->find($id);
    }

    public function findOrFail(int $id, array $with = []): EstadisticaPartido
    {
        return $this->model->with($with)->findOrFail($id);
    }

    public function findByPartido(int $partidoId, array $with = []): Collection
    {
        return $this->model->with($with)->where('partido_id', $partidoId)->get();
    }

    public function findByJugador(int $jugadorId, array $with = []): Collection
    {
        return $this->model->with($with)->where('jugador_id', $jugadorId)->get();
    }

    public function findByJugadorRangoFechas(int $jugadorId, ?Carbon $fechaInicio = null, ?Carbon $fechaFin = null, array $with = []): Collection
    {
        $query = $this->model->with($with)->where('jugador_id', $jugadorId);

        if ($fechaInicio || $fechaFin) {
            $query->whereHas('partido', function ($q) use ($fechaInicio, $fechaFin) {
                if ($fechaInicio) {
                    $q->where('fecha', '>=', $fechaInicio->format('Y-m-d'));
                }
                if ($fechaFin) {
                    $q->where('fecha', '<=', $fechaFin->format('Y-m-d'));
                }
            });
        }

        return $query->orderBy('created_at', 'desc')->get();
    }

    public function create(array $data): EstadisticaPartido
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): bool
    {
        $estadistica = $this->findOrFail($id);
        return $estadistica->update($data);
    }

    public function delete(int $id): bool
    {
        $estadistica = $this->findOrFail($id);
        return $estadistica->delete();
    }
}

