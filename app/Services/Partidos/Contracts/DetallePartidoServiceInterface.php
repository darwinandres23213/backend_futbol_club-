<?php

namespace App\Services\Partidos\Contracts;

use App\Models\Partido\DetallePartido;
use Illuminate\Database\Eloquent\Collection;

interface DetallePartidoServiceInterface
{
    /**
     * Obtener todos los detalles de partidos
     */
    public function getAll(array $with = []): Collection;

    /**
     * Obtener detalle por ID
     */
    public function getById(int $id, array $with = []): DetallePartido;

    /**
     * Obtener detalles por partido
     */
    public function getByPartido(int $partidoId, array $with = []): Collection;

    /**
     * Obtener detalles por equipo
     */
    public function getByEquipo(int $equipoId, array $with = []): Collection;

    /**
     * Crear un nuevo detalle de partido
     */
    public function create(array $data): DetallePartido;

    /**
     * Actualizar un detalle de partido
     */
    public function update(int $id, array $data): DetallePartido;

    /**
     * Eliminar un detalle de partido
     */
    public function delete(int $id): bool;
}

