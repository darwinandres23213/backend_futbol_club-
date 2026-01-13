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

    private const MSG_CANCHA_NO_ENCONTRADA = 'Cancha no encontrada';
    private const MSG_CANCHAS_OBTENIDAS = 'Canchas obtenidas exitosamente';
    private const MSG_CANCHA_OBTENIDA = 'Cancha obtenida exitosamente';
    private const MSG_CANCHA_CREADA = 'Cancha creada exitosamente';
    private const MSG_CANCHA_ACTUALIZADA = 'Cancha actualizada exitosamente';
    private const MSG_CANCHA_ELIMINADA = 'Cancha eliminada exitosamente';
    private const MSG_CANCHAS_TIPO = 'Canchas del tipo obtenidas exitosamente';
    private const MSG_ERROR_CREAR_CANCHA = 'Error al crear cancha: ';

    public function __construct(
        private readonly CanchaServiceInterface $canchaService
    ) {
    }

    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Cancha::class);

        $perPage = $request->get('per_page', 15);
        $canchas = $this->canchaService->getPaginated($perPage);

        return $this->successResponse($canchas, self::MSG_CANCHAS_OBTENIDAS);
    }

    public function show(int $id): JsonResponse
    {
        try {
            $cancha = $this->canchaService->getById($id);
            $this->authorize('view', $cancha);

            return $this->successResponse($cancha, self::MSG_CANCHA_OBTENIDA);
        } catch (\Exception $e) {
            return $this->notFoundResponse(self::MSG_CANCHA_NO_ENCONTRADA);
        }
    }

    public function store(StoreCanchaRequest $request): JsonResponse
    {
        $this->authorize('create', Cancha::class);

        try {
            $cancha = $this->canchaService->create($request->validated());

            return $this->successResponse($cancha, self::MSG_CANCHA_CREADA, 201);
        } catch (\Exception $e) {
            return $this->errorResponse(self::MSG_ERROR_CREAR_CANCHA . $e->getMessage(), 500);
        }
    }

    public function update(UpdateCanchaRequest $request, int $id): JsonResponse
    {
        try {
            $cancha = $this->canchaService->getById($id);
            $this->authorize('update', $cancha);

            $cancha = $this->canchaService->update($id, $request->validated());

            return $this->successResponse($cancha, self::MSG_CANCHA_ACTUALIZADA);
        } catch (\Exception $e) {
            return $this->notFoundResponse(self::MSG_CANCHA_NO_ENCONTRADA);
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $cancha = $this->canchaService->getById($id);
            $this->authorize('delete', $cancha);

            $this->canchaService->delete($id);

            return $this->successResponse(null, self::MSG_CANCHA_ELIMINADA);
        } catch (\Exception $e) {
            return $this->notFoundResponse(self::MSG_CANCHA_NO_ENCONTRADA);
        }
    }

    public function byTipo(string $tipo): JsonResponse
    {
        $this->authorize('viewAny', Cancha::class);

        $canchas = $this->canchaService->getByTipo($tipo);

        return $this->successResponse($canchas, self::MSG_CANCHAS_TIPO);
    }
}

