<?php

namespace App\Services\Auth;

use App\Models\Usuario\Usuario;
use App\Repositories\Usuarios\Contracts\UsuarioRepositoryInterface;
use App\Services\Auth\Contracts\AuthServiceInterface;
use App\Services\Usuarios\Contracts\UsuarioServiceInterface;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;

class AuthService implements AuthServiceInterface
{
    public function __construct(
        private readonly UsuarioRepositoryInterface $usuarioRepository,
        private readonly UsuarioServiceInterface $usuarioService
    ) {
    }

    public function login(string $email, string $password): Usuario
    {
        $usuario = $this->usuarioRepository->findByEmail($email);

        if (!$usuario || !Hash::check($password, $usuario->password)) {
            throw new \InvalidArgumentException('Credenciales inválidas');
        }

        // Validar estado del usuario
        if ($usuario->estado === 'bloqueado') {
            throw new \InvalidArgumentException('Usuario bloqueado');
        }

        if ($usuario->estado === 'inactivo') {
            throw new \InvalidArgumentException('Usuario inactivo');
        }

        return $usuario;
    }

    public function register(array $data): Usuario
    {
        return $this->usuarioService->create($data);
    }

    public function logout(): bool
    {
        try {
            $token = $this->getTokenFromRequest();
            if ($token) {
                JWTAuth::invalidate($token);
            }
            return true;
        } catch (JWTException $e) {
            return false;
        }
    }

    public function refresh(): string
    {
        try {
            $token = $this->getTokenFromRequest();
            if (!$token) {
                throw new \InvalidArgumentException('Token no encontrado');
            }
            return JWTAuth::refresh($token);
        } catch (JWTException $e) {
            throw new \InvalidArgumentException('No se pudo refrescar el token');
        }
    }

    public function me(): ?Usuario
    {
        try {
            $token = $this->getTokenFromRequest();
            if (!$token) {
                return null;
            }
            
            // authenticate() valida el token y carga el usuario desde la BD
            // Esto es necesario para seguridad, pero puede ser lento si la BD no tiene índices
            return JWTAuth::setToken($token)->authenticate();
        } catch (JWTException $e) {
            return null;
        }
    }

    /**
     * Obtener token desde cookie o header
     */
    private function getTokenFromRequest(): ?string
    {
        // Intentar obtener de cookie primero
        $token = request()->cookie('jwt_token');
        
        // Si no está en cookie, intentar del header
        if (!$token) {
            $token = JWTAuth::getToken();
        }
        
        return $token ? (string) $token : null;
    }
}

