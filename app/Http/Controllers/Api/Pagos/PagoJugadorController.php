<?php

namespace App\Http\Controllers\Api\Pagos;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pagos\StorePagoJugadorRequest;
use App\Http\Requests\Pagos\UpdatePagoJugadorRequest;
use App\Models\Pago\PagoJugador;
use App\Services\Pagos\Contracts\PagoJugadorServiceInterface;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PagoJugadorController extends Controller
{
    use ApiResponse;

    public function __construct(
        private readonly PagoJugadorServiceInterface $pagoJugadorService
    ) {
    }

    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', PagoJugador::class);

        $perPage = $request->get('per_page');
        
        // Si no se especifica per_page, devolver todos los pagos
        if ($perPage === null) {
            $pagos = $this->pagoJugadorService->getAll();
            return $this->successResponse($pagos, 'Pagos obtenidos exitosamente');
        }

        $pagos = $this->pagoJugadorService->getPaginated((int) $perPage);
        return $this->successResponse($pagos, 'Pagos obtenidos exitosamente');
    }

    public function show(int $id): JsonResponse
    {
        try {
            $pago = $this->pagoJugadorService->getById($id);
            $this->authorize('view', $pago);

            return $this->successResponse($pago, 'Pago obtenido exitosamente');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Pago no encontrado');
        }
    }

    public function store(StorePagoJugadorRequest $request): JsonResponse
    {
        $this->authorize('create', PagoJugador::class);

        try {
            $pago = $this->pagoJugadorService->create($request->validated());

            return $this->successResponse($pago, 'Pago creado exitosamente', 201);
        } catch (\Exception $e) {
            return $this->errorResponse('Error al crear pago: ' . $e->getMessage(), 500);
        }
    }

    public function update(UpdatePagoJugadorRequest $request, int $id): JsonResponse
    {
        try {
            $pago = $this->pagoJugadorService->getById($id);
            $this->authorize('update', $pago);

            $pago = $this->pagoJugadorService->update($id, $request->validated());

            return $this->successResponse($pago, 'Pago actualizado exitosamente');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Pago no encontrado');
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $pago = $this->pagoJugadorService->getById($id);
            $this->authorize('delete', $pago);

            $this->pagoJugadorService->delete($id);

            return $this->successResponse(null, 'Pago eliminado exitosamente');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Pago no encontrado');
        }
    }

    public function byJugador(int $jugadorId): JsonResponse
    {
        $this->authorize('viewAny', PagoJugador::class);

        $pagos = $this->pagoJugadorService->getByJugador($jugadorId);

        return $this->successResponse($pagos, 'Pagos del jugador obtenidos exitosamente');
    }

    public function byCuota(int $cuotaId): JsonResponse
    {
        $this->authorize('viewAny', PagoJugador::class);

        $pagos = $this->pagoJugadorService->getByCuota($cuotaId);

        return $this->successResponse($pagos, 'Pagos de la cuota obtenidos exitosamente');
    }

    public function byMesAnio(Request $request): JsonResponse
    {
        $this->authorize('viewAny', PagoJugador::class);

        $mes = $request->get('mes');
        $anio = $request->get('anio');
        
        if (!$mes || !$anio) {
            return $this->errorResponse('Los parámetros mes y anio son requeridos', 400);
        }

        $pagos = $this->pagoJugadorService->getByMesAnio($mes, $anio);

        return $this->successResponse($pagos, 'Pagos del mes y año obtenidos exitosamente');
    }

    public function byJugadorMesAnio(Request $request): JsonResponse
    {
        $this->authorize('viewAny', PagoJugador::class);

        $jugadorId = $request->get('jugador_id');
        $mes = $request->get('mes');
        $anio = $request->get('anio');
        
        if (!$jugadorId || !$mes || !$anio) {
            return $this->errorResponse('Los parámetros jugador_id, mes y anio son requeridos', 400);
        }

        $pago = $this->pagoJugadorService->getByJugadorMesAnio($jugadorId, $mes, $anio);

        if (!$pago) {
            return $this->notFoundResponse('Pago no encontrado');
        }

        return $this->successResponse($pago, 'Pago obtenido exitosamente');
    }
}

