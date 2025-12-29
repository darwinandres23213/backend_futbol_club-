<?php

namespace App\Services\Cuotas;

use App\Models\Cuota\Cuota;
use App\Repositories\Cuotas\Contracts\CuotaRepositoryInterface;
use App\Services\Cuotas\Contracts\CuotaServiceInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Carbon\Carbon;

class CuotaService implements CuotaServiceInterface
{
    public function __construct(
        private readonly CuotaRepositoryInterface $cuotaRepository
    ) {
    }

    public function getAll(array $with = []): Collection
    {
        return $this->cuotaRepository->all($with);
    }

    public function getPaginated(int $perPage = 15, array $with = []): LengthAwarePaginator
    {
        return $this->cuotaRepository->paginate($perPage, $with);
    }

    public function getById(int $id, array $with = []): Cuota
    {
        return $this->cuotaRepository->findOrFail($id, $with);
    }

    public function getByCategoria(int $categoriaId, array $with = []): Collection
    {
        return $this->cuotaRepository->findByCategoria($categoriaId, $with);
    }

    public function getActivaByCategoria(int $categoriaId, \Carbon\Carbon $fecha = null, array $with = []): ?Cuota
    {
        $fecha = $fecha ?? Carbon::now();
        return $this->cuotaRepository->findActivaByCategoria($categoriaId, $fecha, $with);
    }

    public function create(array $data): Cuota
    {
        // Validar que fecha_inicio sea anterior a fecha_fin
        if (isset($data['fecha_inicio']) && isset($data['fecha_fin'])) {
            $fechaInicio = Carbon::parse($data['fecha_inicio']);
            $fechaFin = Carbon::parse($data['fecha_fin']);

            if ($fechaInicio->greaterThanOrEqualTo($fechaFin)) {
                throw new \InvalidArgumentException('La fecha de inicio debe ser anterior a la fecha de fin');
            }
        }

        return $this->cuotaRepository->create($data);
    }

    public function update(int $id, array $data): Cuota
    {
        // Validar que fecha_inicio sea anterior a fecha_fin
        if (isset($data['fecha_inicio']) && isset($data['fecha_fin'])) {
            $fechaInicio = Carbon::parse($data['fecha_inicio']);
            $fechaFin = Carbon::parse($data['fecha_fin']);

            if ($fechaInicio->greaterThanOrEqualTo($fechaFin)) {
                throw new \InvalidArgumentException('La fecha de inicio debe ser anterior a la fecha de fin');
            }
        }

        $this->cuotaRepository->update($id, $data);
        return $this->cuotaRepository->findOrFail($id);
    }

    public function delete(int $id): bool
    {
        return $this->cuotaRepository->delete($id);
    }
}

