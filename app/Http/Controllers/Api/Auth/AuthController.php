<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Services\Auth\Contracts\AuthServiceInterface;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cookie as CookieFacade;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;

class AuthController extends Controller
{
    use ApiResponse;

    public function __construct(
        private readonly AuthServiceInterface $authService
    ) {
    }

    /**
     * Iniciar sesión
     */
    public function login(LoginRequest $request): JsonResponse
    {
        try {
            $usuario = $this->authService->login(
                $request->validated()['email'],
                $request->validated()['password']
            );

            $token = JWTAuth::fromUser($usuario);

            $response = $this->successResponse(
                [
                    'usuario' => [
                        'id' => $usuario->id,
                        'nombre' => $usuario->nombre,
                        'email' => $usuario->email,
                        'rol' => $usuario->rol,
                        'estado' => $usuario->estado,
                    ],
                ],
                'Inicio de sesión exitoso'
            );
            
            $cookie = $this->createAuthCookie($token);
            
            return $response->withCookie($cookie);
        } catch (\InvalidArgumentException $e) {
            $message = $e->getMessage();
            $statusCode = 401;
            
            // Mensajes específicos para estados bloqueado/inactivo
            if ($message === 'Usuario bloqueado') {
                return $this->errorResponse('Tu cuenta ha sido bloqueada. Contacta al administrador.', 403);
            }
            
            if ($message === 'Usuario inactivo') {
                return $this->errorResponse('Tu cuenta está inactiva. Contacta al administrador.', 403);
            }
            
            return $this->errorResponse($message, $statusCode);
        } catch (JWTException $e) {
            return $this->errorResponse('Error al generar el token', 500);
        }
    }

    /**
     * Registrar nuevo usuario
     */
    public function register(RegisterRequest $request): JsonResponse
    {
        try {
            $usuario = $this->authService->register($request->validated());

            return $this->successResponse(
                [
                    'usuario' => [
                        'id' => $usuario->id,
                        'nombre' => $usuario->nombre,
                        'email' => $usuario->email,
                        'rol' => $usuario->rol,
                    ],
                ],
                'Usuario registrado exitosamente',
                201
            );
        } catch (\Exception $e) {
            return $this->errorResponse('Error al registrar usuario: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Cerrar sesión
     */
    public function logout(): JsonResponse
    {
        try {
            $this->authService->logout();
        } catch (\Exception $e) {
            // Continuar con la limpieza de la cookie incluso si hay error
        }

        $response = $this->successResponse(
            null,
            'Sesión cerrada exitosamente'
        );
        
        $cookie = $this->createExpiredCookie();
        
        return $response->withCookie($cookie);
    }

    /**
     * Refrescar token
     */
    public function refresh(): JsonResponse
    {
        try {
            $token = $this->authService->refresh();

            $response = $this->successResponse(
                null,
                'Token refrescado exitosamente'
            );
            
            $cookie = $this->createAuthCookie($token);
            
            return $response->withCookie($cookie);
        } catch (\InvalidArgumentException $e) {
            return $this->errorResponse($e->getMessage(), 401);
        } catch (JWTException $e) {
            return $this->errorResponse('Error al refrescar el token', 500);
        }
    }

    /**
     * Obtener usuario autenticado
     */
    public function me(): JsonResponse
    {
        try {
            $usuario = $this->authService->me();

            if (!$usuario) {
                return $this->errorResponse('Usuario no autenticado', 401);
            }

            return $this->successResponse(
                [
                    'usuario' => [
                        'id' => $usuario->id,
                        'nombre' => $usuario->nombre,
                        'email' => $usuario->email,
                        'rol' => $usuario->rol,
                        'estado' => $usuario->estado,
                    ],
                ],
                'Usuario autenticado'
            );
        } catch (\Exception $e) {
            return $this->errorResponse('Error al obtener información del usuario', 500);
        }
    }

    /**
     * Crear cookie de autenticación
     */
    private function createAuthCookie(string $token): \Symfony\Component\HttpFoundation\Cookie
    {
        $ttl = config('jwt.ttl', 60);
        $isProduction = config('app.env') === 'production';
        $sameSite = $isProduction ? 'none' : 'lax';
        $secure = $isProduction;
        $domain = $isProduction ? config('session.domain') : null;
        
        return CookieFacade::make(
            'jwt_token',
            $token,
            $ttl * 60,
            '/',
            $domain,
            $secure,
            true,
            false,
            $sameSite
        );
    }

    /**
     * Crear cookie expirada para eliminarla
     */
    private function createExpiredCookie(): \Symfony\Component\HttpFoundation\Cookie
    {
        $isProduction = config('app.env') === 'production';
        $sameSite = $isProduction ? 'none' : 'lax';
        $secure = $isProduction;
        $domain = $isProduction ? config('session.domain') : null;
        
        return CookieFacade::make(
            'jwt_token',
            '',
            -1,
            '/',
            $domain,
            $secure,
            true,
            false,
            $sameSite
        );
    }
}
