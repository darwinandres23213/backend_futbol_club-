<?php

namespace App\Http\Controllers\Api\Jugadores;

use App\Http\Controllers\Controller;
use App\Models\Jugador\Jugador;
use App\Services\Jugadores\Contracts\JugadorServiceInterface;
use App\Traits\ApiResponse;
use App\Http\Requests\Jugadores\StoreJugadorRequest;
use App\Http\Requests\Jugadores\UpdateJugadorRequest;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class JugadorController extends Controller
{
    use ApiResponse;

    private const MSG_JUGADOR_NO_ENCONTRADO = 'Jugador no encontrado';
    private const MSG_JUGADORES_OBTENIDOS = 'Jugadores obtenidos exitosamente';
    private const MSG_JUGADOR_OBTENIDO = 'Jugador obtenido exitosamente';
    private const MSG_JUGADOR_CREADO = 'Jugador creado exitosamente';
    private const MSG_JUGADOR_ACTUALIZADO = 'Jugador actualizado exitosamente';
    private const MSG_JUGADOR_ELIMINADO = 'Jugador eliminado exitosamente';
    private const MSG_JUGADORES_EQUIPO = 'Jugadores del equipo obtenidos exitosamente';
    private const MSG_JUGADORES_ACUDIENTE = 'Jugadores del acudiente obtenidos exitosamente';
    private const MSG_ERROR_CREAR_JUGADOR = 'Error al crear jugador: ';

    public function __construct(
        private readonly JugadorServiceInterface $jugadorService
    ) {
    }

    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Jugador::class);

        $user = $request->user();
        $perPage = $request->get('per_page');

        // Si no se especifica per_page, devolver todos los jugadores
        if ($perPage === null) {
            $jugadores = match ($user->rol) {
                'administrador', 'directivo' => $this->jugadorService->getAll(),
                'entrenador' => $this->getJugadoresDeEntrenador($user),
                'acudiente' => $this->getJugadoresDeAcudiente($user),
                default => collect([]),
            };
            return $this->successResponse($jugadores, self::MSG_JUGADORES_OBTENIDOS);
        }

        $jugadores = match ($user->rol) {
            'administrador', 'directivo' => $this->jugadorService->getPaginated((int) $perPage),
            'entrenador' => $this->getJugadoresDeEntrenador($user, (int) $perPage),
            'acudiente' => $this->getJugadoresDeAcudiente($user, (int) $perPage),
            default => collect([]),
        };

        return $this->successResponse($jugadores, self::MSG_JUGADORES_OBTENIDOS);
    }

    /**
     * Obtener jugadores de los equipos del entrenador
     */
    private function getJugadoresDeEntrenador($user, ?int $perPage = null)
    {
        $entrenador = $user->entrenador()->first();
        
        if (!$entrenador) {
            $jugadores = collect([]);
        } else {
        $equipoIds = $entrenador->equipos()->pluck('id')->toArray();
        
        if (empty($equipoIds)) {
                $jugadores = collect([]);
            } else {
        // Obtener todos los jugadores de los equipos del entrenador
        $jugadores = Jugador::with(['usuario', 'equipo', 'acudiente'])
            ->whereIn('equipo_id', $equipoIds)
            ->get();
        
        // Agregar estadísticas
        $jugadores = $jugadores->map(function ($jugador) {
            return $this->jugadorService->getById($jugador->id);
        });
            }
        }
        
        return $perPage === null ? $jugadores : $this->paginateCollection($jugadores, $perPage);
    }

    /**
     * Obtener jugadores (hijos) del acudiente
     */
    private function getJugadoresDeAcudiente($user, ?int $perPage = null)
    {
        $acudiente = $user->acudiente()->first();
        
        if (!$acudiente) {
            return collect([]);
        }

        $jugadores = $this->jugadorService->getByAcudiente($acudiente->id);
        
        if ($perPage === null) {
            return $jugadores;
        }
        
        return $this->paginateCollection($jugadores, $perPage);
    }

    /**
     * Paginar una colección manualmente
     */
    private function paginateCollection($collection, int $perPage): LengthAwarePaginator
    {
        $currentPage = max(1, (int) request()->get('page', 1));
        $items = $collection->forPage($currentPage, $perPage);
        $total = $collection->count();

        return new LengthAwarePaginator(
            $items,
            $total,
            $perPage,
            $currentPage,
            ['path' => request()->url(), 'query' => request()->query()]
        );
    }

    public function show(int $id): JsonResponse
    {
        try {
            $jugador = $this->jugadorService->getById($id);
            $this->authorize('view', $jugador);

            return $this->successResponse($jugador, self::MSG_JUGADOR_OBTENIDO);
        } catch (\Exception $e) {
            return $this->notFoundResponse(self::MSG_JUGADOR_NO_ENCONTRADO);
        }
    }

    public function store(StoreJugadorRequest $request): JsonResponse
    {
        $this->authorize('create', Jugador::class);

        try {
            $jugador = $this->jugadorService->create($request->validated());

            return $this->successResponse($jugador, self::MSG_JUGADOR_CREADO, 201);
        } catch (\Exception $e) {
            return $this->errorResponse(self::MSG_ERROR_CREAR_JUGADOR . $e->getMessage(), 500);
        }
    }

    public function update(UpdateJugadorRequest $request, int $id): JsonResponse
    {
        try {
            $jugador = $this->jugadorService->getById($id);
            $this->authorize('update', $jugador);

            $jugador = $this->jugadorService->update($id, $request->validated());

            return $this->successResponse($jugador, self::MSG_JUGADOR_ACTUALIZADO);
        } catch (\Exception $e) {
            return $this->notFoundResponse(self::MSG_JUGADOR_NO_ENCONTRADO);
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $jugador = $this->jugadorService->getById($id);
            $this->authorize('delete', $jugador);

            $this->jugadorService->delete($id);

            return $this->successResponse(null, self::MSG_JUGADOR_ELIMINADO);
        } catch (\Exception $e) {
            return $this->notFoundResponse(self::MSG_JUGADOR_NO_ENCONTRADO);
        }
    }

    public function byEquipo(int $equipoId): JsonResponse
    {
        $this->authorize('viewAny', Jugador::class);

        $jugadores = $this->jugadorService->getByEquipo($equipoId);

        return $this->successResponse($jugadores, self::MSG_JUGADORES_EQUIPO);
    }

    public function byAcudiente(int $acudienteId): JsonResponse
    {
        $this->authorize('viewAny', Jugador::class);

        $jugadores = $this->jugadorService->getByAcudiente($acudienteId);

        return $this->successResponse($jugadores, self::MSG_JUGADORES_ACUDIENTE);
    }
}

