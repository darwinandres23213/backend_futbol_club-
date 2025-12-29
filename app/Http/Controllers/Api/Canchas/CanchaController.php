<?php

namespace App\Http\Controllers\Api\Canchas;

use App\Http\Controllers\Controller;
use App\Models\Cancha\Cancha;
use App\Services\Canchas\Contracts\CanchaServiceInterface;
use App\Traits\ApiResponse;
use App\Http\Requests\Canchas\StoreCanchaRequest;
use App\Http\Requests\Canchas\UpdateCanchaRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CanchaController extends Controller
{
    use ApiResponse;

    public function __construct(
        private readonly CanchaServiceInterface $canchaService
    ) {
    }

    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Cancha::class);

        $perPage = $request->get('per_page', 15);
        $canchas = $this->canchaService->getPaginated($perPage);

        return $this->successResponse($canchas, 'Canchas obtenidas exitosamente');
    }

    public function show(int $id): JsonResponse
    {
        try {
            $cancha = $this->canchaService->getById($id);
            $this->authorize('view', $cancha);

            return $this->successResponse($cancha, 'Cancha obtenida exitosamente');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Cancha no encontrada');
        }
    }

    public function store(StoreCanchaRequest $request): JsonResponse
    {
        $this->authorize('create', Cancha::class);

        try {
            $cancha = $this->canchaService->create($request->validated());

            return $this->successResponse($cancha, 'Cancha creada exitosamente', 201);
        } catch (\Exception $e) {
            return $this->errorResponse('Error al crear cancha: ' . $e->getMessage(), 500);
        }
    }

    public function update(UpdateCanchaRequest $request, int $id): JsonResponse
    {
        try {
            $cancha = $this->canchaService->getById($id);
            $this->authorize('update', $cancha);

            $cancha = $this->canchaService->update($id, $request->validated());

            return $this->successResponse($cancha, 'Cancha actualizada exitosamente');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Cancha no encontrada');
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $cancha = $this->canchaService->getById($id);
            $this->authorize('delete', $cancha);

            $this->canchaService->delete($id);

            return $this->successResponse(null, 'Cancha eliminada exitosamente');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Cancha no encontrada');
        }
    }

    public function byTipo(string $tipo): JsonResponse
    {
        $this->authorize('viewAny', Cancha::class);

        $canchas = $this->canchaService->getByTipo($tipo);

        return $this->successResponse($canchas, 'Canchas del tipo obtenidas exitosamente');
    }
}

