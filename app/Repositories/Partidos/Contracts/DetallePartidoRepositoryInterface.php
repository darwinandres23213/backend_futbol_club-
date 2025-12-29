<?php

namespace App\Repositories\Partidos\Contracts;

use App\Models\Partido\DetallePartido;
use Illuminate\Database\Eloquent\Collection;

interface DetallePartidoRepositoryInterface
{
    /**
     * Obtener todos los detalles de partidos
     */
    public function all(array $with = []): Collection;

    /**
     * Buscar detalle por ID
     */
    public function find(int $id, array $with = []): ?DetallePartido;

    /**
     * Buscar detalle por ID o lanzar excepción
     */
    public function findOrFail(int $id, array $with = []): DetallePartido;

    /**
     * Buscar detalles por partido
     */
    public function findByPartido(int $partidoId, array $with = []): Collection;

    /**
     * Buscar detalles por equipo
     */
    public function findByEquipo(int $equipoId, array $with = []): Collection;

    /**
     * Crear un nuevo detalle de partido
     */
    public function create(array $data): DetallePartido;

    /**
     * Actualizar un detalle de partido
     */
    public function update(int $id, array $data): bool;

    /**
     * Eliminar un detalle de partido
     */
    public function delete(int $id): bool;
}

