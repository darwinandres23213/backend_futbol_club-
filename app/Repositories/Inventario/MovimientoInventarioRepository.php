<?php

namespace App\Repositories\Inventario;

use App\Models\Inventario\MovimientoInventario;
use App\Repositories\Inventario\Contracts\MovimientoInventarioRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class MovimientoInventarioRepository implements MovimientoInventarioRepositoryInterface
{
    public function __construct(
        private readonly MovimientoInventario $model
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

    public function find(int $id, array $with = []): ?MovimientoInventario
    {
        return $this->model->with($with)->find($id);
    }

    public function findOrFail(int $id, array $with = []): MovimientoInventario
    {
        return $this->model->with($with)->findOrFail($id);
    }

    public function findByItem(int $itemId, array $with = []): Collection
    {
        return $this->model->with($with)->where('item_id', $itemId)->get();
    }

    public function findByUsuario(int $usuarioId, array $with = []): Collection
    {
        return $this->model->with($with)->where('usuario_id', $usuarioId)->get();
    }

    public function findByTipo(string $tipo, array $with = []): Collection
    {
        return $this->model->with($with)->where('tipo', $tipo)->get();
    }

    public function findByFecha(\Carbon\Carbon $fecha, array $with = []): Collection
    {
        return $this->model->with($with)->whereDate('fecha', $fecha)->get();
    }

    public function findByRangoFechas(\Carbon\Carbon $fechaInicio, \Carbon\Carbon $fechaFin, array $with = []): Collection
    {
        return $this->model->with($with)
            ->whereBetween('fecha', [$fechaInicio, $fechaFin])
            ->get();
    }

    public function create(array $data): MovimientoInventario
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): bool
    {
        $movimiento = $this->findOrFail($id);
        return $movimiento->update($data);
    }

    public function delete(int $id): bool
    {
        $movimiento = $this->findOrFail($id);
        return $movimiento->delete();
    }
}

