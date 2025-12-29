<?php

namespace App\Repositories\Partidos\Contracts;

use App\Models\Partido\Alineacion;
use Illuminate\Database\Eloquent\Collection;

interface AlineacionRepositoryInterface
{
    /**
     * Obtener todas las alineaciones
     */
    public function all(array $with = []): Collection;

    /**
     * Buscar alineación por ID
     */
    public function find(int $id, array $with = []): ?Alineacion;

    /**
     * Buscar alineación por ID o lanzar excepción
     */
    public function findOrFail(int $id, array $with = []): Alineacion;

    /**
     * Buscar alineaciones por partido
     */
    public function findByPartido(int $partidoId, array $with = []): Collection;

    /**
     * Buscar alineaciones por jugador
     */
    public function findByJugador(int $jugadorId, array $with = []): Collection;

    /**
     * Crear una nueva alineación
     */
    public function create(array $data): Alineacion;

    /**
     * Actualizar una alineación
     */
    public function update(int $id, array $data): bool;

    /**
     * Eliminar una alineación
     */
    public function delete(int $id): bool;
}

