<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class JwtFromCookie
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Si no hay token en el header Authorization, intentar obtenerlo de la cookie
        if (!$request->bearerToken()) {
            $token = $request->cookie('jwt_token');
            
            // Si no se encuentra con el método de Laravel, intentar leer del header Cookie manualmente
            if (!$token) {
                $cookieHeader = $request->header('Cookie');
                if ($cookieHeader) {
                    $cookies = [];
                    foreach (explode(';', $cookieHeader) as $cookie) {
                        $parts = explode('=', trim($cookie), 2);
                        if (count($parts) === 2) {
                            $cookies[trim($parts[0])] = trim($parts[1]);
                        }
                    }
                    
                    if (isset($cookies['jwt_token'])) {
                        $token = $cookies['jwt_token'];
                    }
                }
            }
            
            if ($token) {
                // Establecer el token en el header para que JWT lo pueda usar
                $request->headers->set('Authorization', 'Bearer ' . $token);
            }
        }

        return $next($request);
    }
}
