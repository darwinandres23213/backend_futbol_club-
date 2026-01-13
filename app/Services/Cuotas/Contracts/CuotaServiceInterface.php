<?php

namespace App\Services\Cuotas\Contracts;

use App\Models\Cuota\Cuota;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface CuotaServiceInterface
{
    /**
     * Obtener todas las cuotas
     */
    public function getAll(array $with = []): Collection;

    /**
     * Obtener cuotas paginadas
     */
    public function getPaginated(int $perPage = 15, array $with = []): LengthAwarePaginator;

    /**
     * Obtener cuota por ID
     */
    public function getById(int $id, array $with = []): Cuota;

    /**
     * Obtener cuotas por categoría
     */
    public function getByCategoria(int $categoriaId, array $with = []): Collection;

    /**
     * Obtener cuota activa por categoría y fecha
     */
    public function getActivaByCategoria(int $categoriaId, Carbon $fecha = null, array $with = []): ?Cuota;

    /**
     * Crear una nueva cuota
     */
    public function create(array $data): Cuota;

    /**
     * Actualizar una cuota
     */
    public function update(int $id, array $data): Cuota;

    /**
     * Eliminar una cuota
     */
    public function delete(int $id): bool;
}

