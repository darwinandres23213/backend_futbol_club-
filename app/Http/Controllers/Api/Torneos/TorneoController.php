<?php

namespace App\Http\Controllers\Api\Torneos;

use App\Http\Controllers\Controller;
use App\Http\Requests\Torneos\StoreTorneoRequest;
use App\Http\Requests\Torneos\UpdateTorneoRequest;
use App\Models\Torneo\Torneo;
use App\Services\Torneos\Contracts\TorneoServiceInterface;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TorneoController extends Controller
{
    use ApiResponse;

    public function __construct(
        private readonly TorneoServiceInterface $torneoService
    ) {
    }

    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Torneo::class);

        $perPage = $request->get('per_page');
        
        // Si no se especifica per_page, devolver todos los torneos
        if ($perPage === null) {
            $torneos = $this->torneoService->getAll();
            return $this->successResponse($torneos, 'Torneos obtenidos exitosamente');
        }

        $torneos = $this->torneoService->getPaginated((int) $perPage);
        return $this->successResponse($torneos, 'Torneos obtenidos exitosamente');
    }

    public function show(int $id): JsonResponse
    {
        try {
            $torneo = $this->torneoService->getById($id);
            $this->authorize('view', $torneo);

            return $this->successResponse($torneo, 'Torneo obtenido exitosamente');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Torneo no encontrado');
        }
    }

    public function store(StoreTorneoRequest $request): JsonResponse
    {
        $this->authorize('create', Torneo::class);

        try {
            $torneo = $this->torneoService->create($request->validated());

            return $this->successResponse($torneo, 'Torneo creado exitosamente', 201);
        } catch (\Exception $e) {
            return $this->errorResponse('Error al crear torneo: ' . $e->getMessage(), 500);
        }
    }

    public function update(UpdateTorneoRequest $request, int $id): JsonResponse
    {
        try {
            $torneo = $this->torneoService->getById($id);
            $this->authorize('update', $torneo);

            $torneo = $this->torneoService->update($id, $request->validated());

            return $this->successResponse($torneo, 'Torneo actualizado exitosamente');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Torneo no encontrado');
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $torneo = $this->torneoService->getById($id);
            $this->authorize('delete', $torneo);

            $this->torneoService->delete($id);

            return $this->successResponse(null, 'Torneo eliminado exitosamente');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Torneo no encontrado');
        }
    }

    public function byTemporada(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Torneo::class);

        $temporada = $request->get('temporada');
        
        if (!$temporada) {
            return $this->errorResponse('El parámetro temporada es requerido', 400);
        }

        $torneos = $this->torneoService->getByTemporada($temporada);

        return $this->successResponse($torneos, 'Torneos de la temporada obtenidos exitosamente');
    }
}

