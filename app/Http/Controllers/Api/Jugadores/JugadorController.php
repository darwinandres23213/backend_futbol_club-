<?php

namespace App\Http\Controllers\Api\Jugadores;

use App\Http\Controllers\Controller;
use App\Models\Jugador\Jugador;
use App\Services\Jugadores\Contracts\JugadorServiceInterface;
use App\Traits\ApiResponse;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class JugadorController extends Controller
{
    use ApiResponse;

    public function __construct(
        private readonly JugadorServiceInterface $jugadorService
    ) {
    }

    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Jugador::class);

        $user = $request->user();
        $perPage = $request->get('per_page', 15);

        $jugadores = match ($user->rol) {
            'administrador', 'directivo' => $this->jugadorService->getPaginated($perPage),
            'entrenador' => $this->getJugadoresDeEntrenador($user, $perPage),
            'acudiente' => $this->getJugadoresDeAcudiente($user, $perPage),
            default => collect([]),
        };

        return $this->successResponse($jugadores, 'Jugadores obtenidos exitosamente');
    }

    /**
     * Obtener jugadores de los equipos del entrenador
     */
    private function getJugadoresDeEntrenador($user, int $perPage)
    {
        $entrenador = $user->entrenador()->first();
        
        if (!$entrenador) {
            return collect([]);
        }

        $equipoIds = $entrenador->equipos()->pluck('id')->toArray();
        
        if (empty($equipoIds)) {
            return collect([]);
        }

        // Obtener todos los jugadores de los equipos del entrenador
        $jugadores = Jugador::whereIn('equipo_id', $equipoIds)->get();
        
        // Paginar manualmente
        $currentPage = request()->get('page', 1);
        $items = $jugadores->forPage($currentPage, $perPage);
        $total = $jugadores->count();

        return new LengthAwarePaginator(
            $items,
            $total,
            $perPage,
            $currentPage,
            ['path' => request()->url(), 'query' => request()->query()]
        );
    }

    /**
     * Obtener jugadores (hijos) del acudiente
     */
    private function getJugadoresDeAcudiente($user, int $perPage)
    {
        $acudiente = $user->acudiente()->first();
        
        if (!$acudiente) {
            return collect([]);
        }

        $jugadores = $this->jugadorService->getByAcudiente($acudiente->id);
        
        // Paginar manualmente
        $currentPage = request()->get('page', 1);
        $items = $jugadores->forPage($currentPage, $perPage);
        $total = $jugadores->count();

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

            return $this->successResponse($jugador, 'Jugador obtenido exitosamente');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Jugador no encontrado');
        }
    }

    public function store(Request $request): JsonResponse
    {
        $this->authorize('create', Jugador::class);

        try {
            $jugador = $this->jugadorService->create($request->all());

            return $this->successResponse($jugador, 'Jugador creado exitosamente', 201);
        } catch (\Exception $e) {
            return $this->errorResponse('Error al crear jugador: ' . $e->getMessage(), 500);
        }
    }

    public function update(Request $request, int $id): JsonResponse
    {
        try {
            $jugador = $this->jugadorService->getById($id);
            $this->authorize('update', $jugador);

            $jugador = $this->jugadorService->update($id, $request->all());

            return $this->successResponse($jugador, 'Jugador actualizado exitosamente');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Jugador no encontrado');
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $jugador = $this->jugadorService->getById($id);
            $this->authorize('delete', $jugador);

            $this->jugadorService->delete($id);

            return $this->successResponse(null, 'Jugador eliminado exitosamente');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Jugador no encontrado');
        }
    }

    public function byEquipo(int $equipoId): JsonResponse
    {
        $this->authorize('viewAny', Jugador::class);

        $jugadores = $this->jugadorService->getByEquipo($equipoId);

        return $this->successResponse($jugadores, 'Jugadores del equipo obtenidos exitosamente');
    }

    public function byAcudiente(int $acudienteId): JsonResponse
    {
        $this->authorize('viewAny', Jugador::class);

        $jugadores = $this->jugadorService->getByAcudiente($acudienteId);

        return $this->successResponse($jugadores, 'Jugadores del acudiente obtenidos exitosamente');
    }
}

