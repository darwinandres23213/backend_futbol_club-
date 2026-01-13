<?php

namespace App\Http\Controllers\Api\Inventario;

use App\Http\Controllers\Controller;
use App\Services\Inventario\Contracts\MovimientoInventarioServiceInterface;
use App\Traits\ApiResponse;
use App\Http\Requests\Inventario\StoreMovimientoInventarioRequest;
use App\Http\Requests\Inventario\UpdateMovimientoInventarioRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Carbon\Carbon;

class MovimientoInventarioController extends Controller
{
    use ApiResponse;

    public function __construct(
        private readonly MovimientoInventarioServiceInterface $movimientoInventarioService
    ) {
    }

    public function index(Request $request): JsonResponse
    {
        $perPage = $request->get('per_page');
        
        if ($perPage === null) {
            // Si no se especifica per_page, devolver todos los movimientos
            $movimientos = $this->movimientoInventarioService->getAll(['item', 'usuario']);
            return $this->successResponse($movimientos, 'Movimientos de inventario obtenidos exitosamente');
        }

        $movimientos = $this->movimientoInventarioService->getPaginated((int) $perPage);
        return $this->successResponse($movimientos, 'Movimientos de inventario obtenidos exitosamente');
    }

    public function show(int $id): JsonResponse
    {
        try {
            $movimiento = $this->movimientoInventarioService->getById($id);

            return $this->successResponse($movimiento, 'Movimiento de inventario obtenido exitosamente');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Movimiento de inventario no encontrado');
        }
    }

    public function store(StoreMovimientoInventarioRequest $request): JsonResponse
    {
        try {
            $movimiento = $this->movimientoInventarioService->create($request->validated());

            return $this->successResponse($movimiento, 'Movimiento de inventario creado exitosamente', 201);
        } catch (\Exception $e) {
            return $this->errorResponse('Error al crear movimiento: ' . $e->getMessage(), 500);
        }
    }

    public function update(UpdateMovimientoInventarioRequest $request, int $id): JsonResponse
    {
        try {
            $movimiento = $this->movimientoInventarioService->update($id, $request->validated());

            return $this->successResponse($movimiento, 'Movimiento de inventario actualizado exitosamente');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Movimiento de inventario no encontrado');
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $this->movimientoInventarioService->delete($id);

            return $this->successResponse(null, 'Movimiento de inventario eliminado exitosamente');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Movimiento de inventario no encontrado');
        }
    }

    public function byItem(int $itemId): JsonResponse
    {
        $movimientos = $this->movimientoInventarioService->getByItem($itemId);

        return $this->successResponse($movimientos, 'Movimientos del item obtenidos exitosamente');
    }

    public function byUsuario(int $usuarioId): JsonResponse
    {
        $movimientos = $this->movimientoInventarioService->getByUsuario($usuarioId);

        return $this->successResponse($movimientos, 'Movimientos del usuario obtenidos exitosamente');
    }

    public function byTipo(Request $request): JsonResponse
    {
        $tipo = $request->get('tipo');
        
        if (!$tipo) {
            return $this->errorResponse('El parámetro tipo es requerido', 400);
        }

        $movimientos = $this->movimientoInventarioService->getByTipo($tipo);

        return $this->successResponse($movimientos, 'Movimientos por tipo obtenidos exitosamente');
    }

    public function byFecha(Request $request): JsonResponse
    {
        $fecha = $request->get('fecha');
        
        if (!$fecha) {
            return $this->errorResponse('El parámetro fecha es requerido', 400);
        }

        try {
            $fechaCarbon = Carbon::parse($fecha);
            $movimientos = $this->movimientoInventarioService->getByFecha($fechaCarbon);

            return $this->successResponse($movimientos, 'Movimientos de la fecha obtenidos exitosamente');
        } catch (\Exception $e) {
            return $this->errorResponse('Error al procesar la fecha: ' . $e->getMessage(), 400);
        }
    }

    public function byRangoFechas(Request $request): JsonResponse
    {
        $fechaInicio = $request->get('fecha_inicio');
        $fechaFin = $request->get('fecha_fin');
        
        if (!$fechaInicio || !$fechaFin) {
            return $this->errorResponse('Los parámetros fecha_inicio y fecha_fin son requeridos', 400);
        }

        try {
            $fechaInicioCarbon = Carbon::parse($fechaInicio);
            $fechaFinCarbon = Carbon::parse($fechaFin);
            $movimientos = $this->movimientoInventarioService->getByRangoFechas($fechaInicioCarbon, $fechaFinCarbon);

            return $this->successResponse($movimientos, 'Movimientos del rango de fechas obtenidos exitosamente');
        } catch (\Exception $e) {
            return $this->errorResponse('Error al procesar las fechas: ' . $e->getMessage(), 400);
        }
    }
}

