<?php

namespace App\Repositories\Cuotas\Contracts;

use App\Models\Cuota\Cuota;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface CuotaRepositoryInterface
{
    /**
     * Obtener todas las cuotas
     */
    public function all(array $with = []): Collection;

    /**
     * Obtener cuotas paginadas
     */
    public function paginate(int $perPage = 15, array $with = []): LengthAwarePaginator;

    /**
     * Buscar cuota por ID
     */
    public function find(int $id, array $with = []): ?Cuota;

    /**
     * Buscar cuota por ID o lanzar excepción
     */
    public function findOrFail(int $id, array $with = []): Cuota;

    /**
     * Buscar cuotas por categoría
     */
    public function findByCategoria(int $categoriaId, array $with = []): Collection;

    /**
     * Buscar cuota activa por categoría y fecha
     */
    public function findActivaByCategoria(int $categoriaId, Carbon $fecha, array $with = []): ?Cuota;

    /**
     * Crear una nueva cuota
     */
    public function create(array $data): Cuota;

    /**
     * Actualizar una cuota
     */
    public function update(int $id, array $data): bool;

    /**
     * Eliminar una cuota
     */
    public function delete(int $id): bool;
}

