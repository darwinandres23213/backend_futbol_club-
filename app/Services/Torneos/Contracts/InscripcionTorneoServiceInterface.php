<?php

namespace App\Services\Torneos\Contracts;

use App\Models\Torneo\InscripcionTorneo;
use Illuminate\Database\Eloquent\Collection;

interface InscripcionTorneoServiceInterface
{
    /**
     * Obtener todas las inscripciones
     */
    public function getAll(array $with = []): Collection;

    /**
     * Obtener inscripción por ID
     */
    public function getById(int $id, array $with = []): InscripcionTorneo;

    /**
     * Obtener inscripciones por torneo
     */
    public function getByTorneo(int $torneoId, array $with = []): Collection;

    /**
     * Obtener inscripciones por equipo
     */
    public function getByEquipo(int $equipoId, array $with = []): Collection;

    /**
     * Obtener inscripción por torneo y equipo
     */
    public function getByTorneoEquipo(int $torneoId, int $equipoId, array $with = []): ?InscripcionTorneo;

    /**
     * Obtener inscripciones por estado
     */
    public function getByEstado(string $estado, array $with = []): Collection;

    /**
     * Crear una nueva inscripción
     */
    public function create(array $data): InscripcionTorneo;

    /**
     * Actualizar una inscripción
     */
    public function update(int $id, array $data): InscripcionTorneo;

    /**
     * Eliminar una inscripción
     */
    public function delete(int $id): bool;
}

