<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Services\Auth\Contracts\AuthServiceInterface;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cookie as CookieFacade;
use Illuminate\Support\Facades\Log;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;

class AuthController extends Controller
{
    use ApiResponse;

    private const MSG_USUARIO_BLOQUEADO = 'Usuario bloqueado';
    private const MSG_USUARIO_INACTIVO = 'Usuario inactivo';
    private const MSG_LOGIN_EXITOSO = 'Inicio de sesión exitoso';
    private const MSG_USUARIO_REGISTRADO = 'Usuario registrado exitosamente';
    private const MSG_SESION_CERRADA = 'Sesión cerrada exitosamente';
    private const MSG_TOKEN_REFRESHED = 'Token refrescado exitosamente';
    private const MSG_USUARIO_AUTENTICADO = 'Usuario autenticado';
    private const MSG_ERROR_GENERAR_TOKEN = 'Error al generar el token';
    private const MSG_ERROR_REFRESCAR_TOKEN = 'Error al refrescar el token';
    private const MSG_ERROR_REGISTRAR = 'Error al registrar usuario: ';
    private const MSG_ERROR_OBTENER_USUARIO = 'Error al obtener información del usuario';
    private const MSG_USUARIO_NO_AUTENTICADO = 'Usuario no autenticado';
    private const COOKIE_NAME = 'jwt_token';
    private const COOKIE_PATH = '/';
    private const COOKIE_HTTP_ONLY = true;
    private const COOKIE_RAW = false;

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
                self::MSG_LOGIN_EXITOSO
            );
            
            $cookie = $this->createAuthCookie($token);
            
            return $response->withCookie($cookie);
        } catch (\InvalidArgumentException $e) {
            return $this->handleLoginException($e);
        } catch (JWTException $e) {
            return $this->errorResponse(self::MSG_ERROR_GENERAR_TOKEN, 500);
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
                self::MSG_USUARIO_REGISTRADO,
                201
            );
        } catch (\Exception $e) {
            return $this->errorResponse(self::MSG_ERROR_REGISTRAR . $e->getMessage(), 500);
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
            Log::warning('Error al cerrar sesión', [
                'message' => $e->getMessage(),
            ]);
        }

        $response = $this->successResponse(
            null,
            self::MSG_SESION_CERRADA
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
                self::MSG_TOKEN_REFRESHED
            );
            
            $cookie = $this->createAuthCookie($token);
            
            return $response->withCookie($cookie);
        } catch (\InvalidArgumentException $e) {
            return $this->errorResponse($e->getMessage(), 401);
        } catch (JWTException $e) {
            return $this->errorResponse(self::MSG_ERROR_REFRESCAR_TOKEN, 500);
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
                return $this->errorResponse(self::MSG_USUARIO_NO_AUTENTICADO, 401);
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
                self::MSG_USUARIO_AUTENTICADO
            );
        } catch (\Exception $e) {
            return $this->errorResponse(self::MSG_ERROR_OBTENER_USUARIO, 500);
        }
    }

    /**
     * Manejar excepciones de login
     */
    private function handleLoginException(\InvalidArgumentException $e): JsonResponse
    {
        $message = $e->getMessage();
        
        if ($message === self::MSG_USUARIO_BLOQUEADO) {
            return $this->errorResponse('Tu cuenta ha sido bloqueada. Contacta al administrador.', 403);
        }
        
        if ($message === self::MSG_USUARIO_INACTIVO) {
            return $this->errorResponse('Tu cuenta está inactiva. Contacta al administrador.', 403);
        }
        
        return $this->errorResponse($message, 401);
    }

    /**
     * Crear cookie de autenticación
     */
    private function createAuthCookie(string $token): \Symfony\Component\HttpFoundation\Cookie
    {
        $ttl = config('jwt.ttl', 60);
        $cookieConfig = $this->getCookieConfig();
        
        return CookieFacade::make(
            self::COOKIE_NAME,
            $token,
            $ttl * 60,
            self::COOKIE_PATH,
            $cookieConfig['domain'],
            $cookieConfig['secure'],
            self::COOKIE_HTTP_ONLY,
            self::COOKIE_RAW,
            $cookieConfig['sameSite']
        );
    }

    /**
     * Crear cookie expirada para eliminarla
     */
    private function createExpiredCookie(): \Symfony\Component\HttpFoundation\Cookie
    {
        $cookieConfig = $this->getCookieConfig();
        
        return CookieFacade::make(
            self::COOKIE_NAME,
            '',
            -1,
            self::COOKIE_PATH,
            $cookieConfig['domain'],
            $cookieConfig['secure'],
            self::COOKIE_HTTP_ONLY,
            self::COOKIE_RAW,
            $cookieConfig['sameSite']
        );
    }

    /**
     * Obtener configuración de cookie según el entorno
     */
    private function getCookieConfig(): array
    {
        $isProduction = config('app.env') === 'production';
        
        return [
            'sameSite' => $isProduction ? 'none' : 'lax',
            'secure' => $isProduction,
            'domain' => $isProduction ? config('session.domain') : null,
        ];
    }
}
