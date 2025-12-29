<?php

namespace App\Repositories\Torneos\Contracts;

use App\Models\Torneo\InscripcionTorneo;
use Illuminate\Database\Eloquent\Collection;

interface InscripcionTorneoRepositoryInterface
{
    /**
     * Obtener todas las inscripciones
     */
    public function all(array $with = []): Collection;

    /**
     * Buscar inscripción por ID
     */
    public function find(int $id, array $with = []): ?InscripcionTorneo;

    /**
     * Buscar inscripción por ID o lanzar excepción
     */
    public function findOrFail(int $id, array $with = []): InscripcionTorneo;

    /**
     * Buscar inscripciones por torneo
     */
    public function findByTorneo(int $torneoId, array $with = []): Collection;

    /**
     * Buscar inscripciones por equipo
     */
    public function findByEquipo(int $equipoId, array $with = []): Collection;

    /**
     * Buscar inscripción por torneo y equipo
     */
    public function findByTorneoEquipo(int $torneoId, int $equipoId, array $with = []): ?InscripcionTorneo;

    /**
     * Buscar inscripciones por estado
     */
    public function findByEstado(string $estado, array $with = []): Collection;

    /**
     * Crear una nueva inscripción
     */
    public function create(array $data): InscripcionTorneo;

    /**
     * Actualizar una inscripción
     */
    public function update(int $id, array $data): bool;

    /**
     * Eliminar una inscripción
     */
    public function delete(int $id): bool;
}

