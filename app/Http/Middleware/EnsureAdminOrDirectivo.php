<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminOrDirectivo
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'No autenticado',
            ], 401);
        }

        // Admin o directivo pueden continuar
        if (in_array($user->rol, ['administrador', 'directivo'])) {
            return $next($request);
        }

        return response()->json([
            'success' => false,
            'message' => 'No tienes permisos para realizar esta acción',
        ], 403);
    }
}

