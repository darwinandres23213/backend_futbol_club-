<?php

use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Tymon\JWTAuth\Exceptions\JWTException;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Tymon\JWTAuth\Exceptions\TokenInvalidException;
use Tymon\JWTAuth\Exceptions\TokenBlacklistedException;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Log;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        health: '/up',
    )
    ->withProviders([
        \App\Providers\AuthServiceProvider::class,
        \App\Providers\RepositoryServiceProvider::class,
        \App\Providers\ServiceServiceProvider::class,
        \Tymon\JWTAuth\Providers\LaravelServiceProvider::class,
    ])
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->encryptCookies(except: [
            'jwt_token',
        ]);
        
        $middleware->validateCsrfTokens(except: [
            'api/*',
        ]);
        
        $middleware->prependToGroup('api', \App\Http\Middleware\JwtFromCookie::class);
        
        $middleware->alias([
            'jwt.cookie' => \App\Http\Middleware\JwtFromCookie::class,
            'role' => \App\Http\Middleware\EnsureRole::class,
            'admin.directivo' => \App\Http\Middleware\EnsureAdminOrDirectivo::class,
            'entrenador' => \App\Http\Middleware\EnsureEntrenador::class,
            'jugador' => \App\Http\Middleware\EnsureJugador::class,
            'acudiente' => \App\Http\Middleware\EnsureAcudiente::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(function (Request $request) {
            if ($request->is('api/*')) {
                return true;
            }
            return $request->expectsJson();
        });

        $exceptions->render(function (AuthenticationException $e, Request $request) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No autenticado. Por favor, inicia sesión.',
                ], 401);
            }
            return response()->json([
                'success' => false,
                'message' => 'No autenticado. Por favor, inicia sesión.',
            ], 401);
        });

        $exceptions->render(function (TokenExpiredException $e, Request $request) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Token expirado. Por favor, inicia sesión nuevamente.',
                ], 401);
            }
            return null;
        });

        $exceptions->render(function (TokenInvalidException $e, Request $request) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Token inválido. Por favor, inicia sesión nuevamente.',
                ], 401);
            }
            return null;
        });

        $exceptions->render(function (TokenBlacklistedException $e, Request $request) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Token no válido. Por favor, inicia sesión nuevamente.',
                ], 401);
            }
            return null;
        });

        $exceptions->render(function (JWTException $e, Request $request) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error de autenticación. Por favor, inicia sesión nuevamente.',
                ], 401);
            }
            return null;
        });


        $exceptions->render(function (AccessDeniedHttpException $e, Request $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'No tienes permisos para realizar esta acción.',
                ], 403);
            }
        });

        $exceptions->render(function (NotFoundHttpException $e, Request $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Recurso no encontrado.',
                ], 404);
            }
        });

        $exceptions->render(function (\Illuminate\Validation\ValidationException $e, Request $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error de validación',
                    'errors' => $e->errors(),
                ], 422);
            }
        });

        // Manejar errores de base de datos
        $exceptions->render(function (QueryException $e, Request $request) {
            if ($request->is('api/*')) {
                // Log del error completo para debugging
                Log::error('Database error', [
                    'message' => $e->getMessage(),
                    'sql' => $e->getSql(),
                    'bindings' => $e->getBindings(),
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                ]);

                // Mostrar mensaje genérico al usuario
                return response()->json([
                    'success' => false,
                    'message' => 'Error en el servidor. Por favor, intente nuevamente.',
                ], 500);
            }
            return null;
        });

        $exceptions->render(function (\Throwable $e, Request $request) {
            if ($request->is('api/*')) {
                $statusCode = method_exists($e, 'getStatusCode') 
                    ? $e->getStatusCode() 
                    : 500;

                $message = $e->getMessage() ?: 'Error interno del servidor';

                if (config('app.env') === 'production' && $statusCode === 500) {
                    $message = 'Error interno del servidor';
                }

                return response()->json([
                    'success' => false,
                    'message' => $message,
                ], $statusCode);
            }
        });
    })->create();
