<?php

namespace App\Services\Inventario;

use App\Models\Inventario\MovimientoInventario;
use App\Repositories\Inventario\Contracts\InventarioItemRepositoryInterface;
use App\Repositories\Inventario\Contracts\MovimientoInventarioRepositoryInterface;
use App\Services\Inventario\Contracts\MovimientoInventarioServiceInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MovimientoInventarioService implements MovimientoInventarioServiceInterface
{
    public function __construct(
        private readonly MovimientoInventarioRepositoryInterface $movimientoInventarioRepository,
        private readonly InventarioItemRepositoryInterface $inventarioItemRepository
    ) {
    }

    public function getAll(array $with = []): Collection
    {
        $defaultWith = ['item', 'usuario'];
        $with = array_merge($defaultWith, $with);
        return $this->movimientoInventarioRepository->all($with);
    }

    public function getPaginated(int $perPage = 15, array $with = []): LengthAwarePaginator
    {
        $defaultWith = ['item', 'usuario'];
        $with = array_merge($defaultWith, $with);
        return $this->movimientoInventarioRepository->paginate($perPage, $with);
    }

    public function getById(int $id, array $with = []): MovimientoInventario
    {
        return $this->movimientoInventarioRepository->findOrFail($id, $with);
    }

    public function getByItem(int $itemId, array $with = []): Collection
    {
        return $this->movimientoInventarioRepository->findByItem($itemId, $with);
    }

    public function getByUsuario(int $usuarioId, array $with = []): Collection
    {
        return $this->movimientoInventarioRepository->findByUsuario($usuarioId, $with);
    }

    public function getByTipo(string $tipo, array $with = []): Collection
    {
        return $this->movimientoInventarioRepository->findByTipo($tipo, $with);
    }

    public function getByFecha(\Carbon\Carbon $fecha, array $with = []): Collection
    {
        return $this->movimientoInventarioRepository->findByFecha($fecha, $with);
    }

    public function getByRangoFechas(\Carbon\Carbon $fechaInicio, \Carbon\Carbon $fechaFin, array $with = []): Collection
    {
        if ($fechaInicio->greaterThan($fechaFin)) {
            throw new \InvalidArgumentException('La fecha de inicio debe ser anterior a la fecha de fin');
        }

        return $this->movimientoInventarioRepository->findByRangoFechas($fechaInicio, $fechaFin, $with);
    }

    public function create(array $data): MovimientoInventario
    {
        // Validar que la cantidad no sea negativa
        if (isset($data['cantidad']) && $data['cantidad'] <= 0) {
            throw new \InvalidArgumentException('La cantidad debe ser mayor a cero');
        }

        // Establecer fecha si no está presente
        if (!isset($data['fecha'])) {
            $data['fecha'] = Carbon::now();
        }

        return DB::transaction(function () use ($data) {
            // Crear el movimiento
            $movimiento = $this->movimientoInventarioRepository->create($data);

            // Actualizar el stock del item según el tipo de movimiento
            $item = $this->inventarioItemRepository->findOrFail($data['item_id']);
            $nuevoStock = $item->stock_actual;

            if ($data['tipo'] === 'entrada') {
                $nuevoStock += $data['cantidad'];
            } elseif ($data['tipo'] === 'salida') {
                $nuevoStock -= $data['cantidad'];
                if ($nuevoStock < 0) {
                    throw new \InvalidArgumentException('No hay suficiente stock para esta salida');
                }
            }

            $this->inventarioItemRepository->updateStock($item->id, $nuevoStock);

            return $movimiento;
        });
    }

    public function update(int $id, array $data): MovimientoInventario
    {
        // Validar que la cantidad no sea negativa
        if (isset($data['cantidad']) && $data['cantidad'] <= 0) {
            throw new \InvalidArgumentException('La cantidad debe ser mayor a cero');
        }

        $this->movimientoInventarioRepository->update($id, $data);
        return $this->movimientoInventarioRepository->findOrFail($id);
    }

    public function delete(int $id): bool
    {
        return $this->movimientoInventarioRepository->delete($id);
    }
}

