<?php

namespace App\Services\Partidos\Contracts;

use App\Models\Partido\Alineacion;
use Illuminate\Database\Eloquent\Collection;

interface AlineacionServiceInterface
{
    /**
     * Obtener todas las alineaciones
     */
    public function getAll(array $with = []): Collection;

    /**
     * Obtener alineación por ID
     */
    public function getById(int $id, array $with = []): Alineacion;

    /**
     * Obtener alineaciones por partido
     */
    public function getByPartido(int $partidoId, array $with = []): Collection;

    /**
     * Obtener alineaciones por jugador
     */
    public function getByJugador(int $jugadorId, array $with = []): Collection;

    /**
     * Crear una nueva alineación
     */
    public function create(array $data): Alineacion;

    /**
     * Actualizar una alineación
     */
    public function update(int $id, array $data): Alineacion;

    /**
     * Eliminar una alineación
     */
    public function delete(int $id): bool;
}

