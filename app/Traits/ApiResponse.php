<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Log;

trait ApiResponse
{

    protected function successResponse($data = null, string $message = 'Operación exitosa', int $statusCode = 200): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
        ], $statusCode);
    }

    protected function errorResponse(string $message = 'Error en la operación', int $statusCode = 400, $errors = null): JsonResponse
    {
        $response = [
            'success' => false,
            'message' => $message,
        ];

        if ($errors !== null) {
            $response['errors'] = $errors;
        }

        return response()->json($response, $statusCode);
    }


    protected function notFoundResponse(string $message = 'Recurso no encontrado'): JsonResponse
    {
        return $this->errorResponse($message, 404);
    }


    protected function validationErrorResponse($errors, string $message = 'Error de validación'): JsonResponse
    {
        return $this->errorResponse($message, 422, $errors);
    }

    /**
     * Manejar excepciones y devolver respuesta apropiada
     * Oculta errores de base de datos y muestra mensaje genérico
     */
    protected function handleException(\Exception $e, string $defaultMessage = 'Error en el servidor'): JsonResponse
    {
        // Log del error completo para debugging
        Log::error('Exception caught', [
            'message' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine(),
            'trace' => $e->getTraceAsString(),
        ]);

        // Si es un error de base de datos, mostrar mensaje genérico
        if ($e instanceof QueryException) {
            return $this->errorResponse('Error en el servidor. Por favor, intente nuevamente.', 500);
        }

        // Si es un error de validación, devolver el mensaje original
        if ($e instanceof \Illuminate\Validation\ValidationException) {
            return $this->validationErrorResponse($e->errors(), $e->getMessage());
        }

        // Para otros errores, mostrar mensaje genérico en producción
        if (config('app.env') === 'production') {
            return $this->errorResponse($defaultMessage, 500);
        }

        // En desarrollo, mostrar el mensaje real
        return $this->errorResponse($e->getMessage(), 500);
    }
}

