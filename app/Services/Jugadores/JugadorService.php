<?php

namespace App\Services\Jugadores;

use App\Models\Jugador\Jugador;
use App\Repositories\Jugadores\Contracts\JugadorRepositoryInterface;
use App\Services\Jugadores\Contracts\JugadorServiceInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Carbon\Carbon;

class JugadorService implements JugadorServiceInterface
{
    public function __construct(
        private readonly JugadorRepositoryInterface $jugadorRepository
    ) {
    }

    public function getAll(array $with = []): Collection
    {
        $defaultWith = ['usuario', 'equipo', 'acudiente'];
        $with = array_merge($defaultWith, $with);
        $jugadores = $this->jugadorRepository->all($with);
        
        // Agregar estadísticas a cada jugador
        return $jugadores->map(function ($jugador) {
            return $this->addEstadisticas($jugador);
        });
    }

    public function getPaginated(int $perPage = 15, array $with = []): LengthAwarePaginator
    {
        $defaultWith = ['usuario', 'equipo', 'acudiente'];
        $with = array_merge($defaultWith, $with);
        $paginator = $this->jugadorRepository->paginate($perPage, $with);
        
        // Agregar estadísticas a cada jugador
        $paginator->getCollection()->transform(function ($jugador) {
            return $this->addEstadisticas($jugador);
        });
        
        return $paginator;
    }

    private function addEstadisticas(Jugador $jugador): Jugador
    {
        // Calcular estadísticas desde estadisticas_partido
        $estadisticas = $jugador->estadisticasPartido();
        
        // Sumar asistencias, goles y tarjetas
        $jugador->total_asistencias = (int) $estadisticas->sum('asistencias');
        $jugador->total_goles = (int) $estadisticas->sum('goles');
        $jugador->total_tarjetas_amarillas = (int) $estadisticas->sum('tarjetas_amarillas');
        $jugador->total_tarjetas_rojas = (int) $estadisticas->sum('tarjetas_rojas');
        
        // Verificar si está lesionado (tiene una lesión activa)
        $lesionActiva = $jugador->lesiones()
            ->where(function ($query) {
                $query->where('estado', 'activa')
                    ->orWhere(function ($q) {
                        $q->whereNull('fecha_fin')
                            ->orWhere('fecha_fin', '>=', now());
                    });
            })
            ->exists();
        
        $jugador->esta_lesionado = $lesionActiva;
        
        return $jugador;
    }

    public function getById(int $id, array $with = []): Jugador
    {
        $defaultWith = ['usuario', 'equipo', 'acudiente'];
        $with = array_merge($defaultWith, $with);
        $jugador = $this->jugadorRepository->findOrFail($id, $with);
        return $this->addEstadisticas($jugador);
    }

    public function getByEquipo(int $equipoId, array $with = []): Collection
    {
        $defaultWith = ['usuario', 'equipo', 'acudiente'];
        $with = array_merge($defaultWith, $with);
        $jugadores = $this->jugadorRepository->findByEquipo($equipoId, $with);
        
        return $jugadores->map(function ($jugador) {
            return $this->addEstadisticas($jugador);
        });
    }

    public function getByAcudiente(int $acudienteId, array $with = []): Collection
    {
        $defaultWith = ['usuario', 'equipo', 'acudiente'];
        $with = array_merge($defaultWith, $with);
        $jugadores = $this->jugadorRepository->findByAcudiente($acudienteId, $with);
        
        return $jugadores->map(function ($jugador) {
            return $this->addEstadisticas($jugador);
        });
    }

    public function getByEstado(string $estado, array $with = []): Collection
    {
        return $this->jugadorRepository->findByEstado($estado, $with);
    }

    public function getByPosicion(string $posicion, array $with = []): Collection
    {
        return $this->jugadorRepository->findByPosicion($posicion, $with);
    }

    public function create(array $data): Jugador
    {
        // Calcular edad si se proporciona fecha_nacimiento
        if (isset($data['fecha_nacimiento'])) {
            $fechaNacimiento = Carbon::parse($data['fecha_nacimiento']);
            $data['edad'] = $fechaNacimiento->age;
        }

        return $this->jugadorRepository->create($data);
    }

    public function update(int $id, array $data): Jugador
    {
        // Recalcular edad si se actualiza fecha_nacimiento
        if (isset($data['fecha_nacimiento'])) {
            $fechaNacimiento = Carbon::parse($data['fecha_nacimiento']);
            $data['edad'] = $fechaNacimiento->age;
        } elseif (!isset($data['edad'])) {
            // Si no se envía fecha_nacimiento ni edad, recalcular desde la fecha existente
            $jugador = $this->jugadorRepository->findOrFail($id);
            if ($jugador->fecha_nacimiento) {
                $fechaNacimiento = Carbon::parse($jugador->fecha_nacimiento);
                $data['edad'] = $fechaNacimiento->age;
            }
        }

        $this->jugadorRepository->update($id, $data);
        return $this->jugadorRepository->findOrFail($id);
    }

    public function delete(int $id): bool
    {
        return $this->jugadorRepository->delete($id);
    }

    public function search(array $filters, array $with = []): Collection
    {
        return $this->jugadorRepository->search($filters, $with);
    }
}

