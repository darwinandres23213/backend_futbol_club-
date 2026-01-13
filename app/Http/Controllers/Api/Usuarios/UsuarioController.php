<?php

namespace App\Http\Controllers\Api\Usuarios;

use App\Http\Controllers\Controller;
use App\Http\Requests\Usuarios\StoreUsuarioRequest;
use App\Http\Requests\Usuarios\UpdateUsuarioRequest;
use App\Models\Usuario\Usuario;
use App\Services\Usuarios\Contracts\UsuarioServiceInterface;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UsuarioController extends Controller
{
    use ApiResponse;

    private const MSG_USUARIO_NO_ENCONTRADO = 'Usuario no encontrado';
    private const MSG_USUARIOS_OBTENIDOS = 'Usuarios obtenidos exitosamente';
    private const MSG_USUARIO_OBTENIDO = 'Usuario obtenido exitosamente';
    private const MSG_USUARIO_CREADO = 'Usuario creado exitosamente';
    private const MSG_USUARIO_ACTUALIZADO = 'Usuario actualizado exitosamente';
    private const MSG_USUARIO_ELIMINADO = 'Usuario eliminado exitosamente';
    private const ROL_JUGADOR = 'jugador';
    private const ROL_ENTRENADOR = 'entrenador';
    private const ROL_ACUDIENTE = 'acudiente';

    public function __construct(
        private readonly UsuarioServiceInterface $usuarioService
    ) {
    }

    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Usuario::class);

        $perPage = $request->get('per_page', 15);
        $usuarios = $this->usuarioService->getPaginated($perPage);

        return $this->successResponse($usuarios, self::MSG_USUARIOS_OBTENIDOS);
    }

    public function show(int $id): JsonResponse
    {
        try {
            $usuario = $this->usuarioService->getById($id);
            $this->authorize('view', $usuario);

            return $this->successResponse($usuario, self::MSG_USUARIO_OBTENIDO);
        } catch (\Exception $e) {
            return $this->notFoundResponse(self::MSG_USUARIO_NO_ENCONTRADO);
        }
    }

    public function store(StoreUsuarioRequest $request): JsonResponse
    {
        try {
            $validated = $request->validated();
            $rol = $validated['rol'] ?? null;
            
            $usuarioData = $this->extractUsuarioData($validated, $rol);
            $roleData = $this->extractRoleData($validated, $rol);
            $fotoUrl = $validated['foto_url'] ?? null;
            
            $usuario = $this->createUsuario($usuarioData, $roleData, $fotoUrl);

            return $this->successResponse($usuario, self::MSG_USUARIO_CREADO, 201);
        } catch (\Exception $e) {
            return $this->handleException($e, 'Error al crear usuario');
        }
    }

    public function update(UpdateUsuarioRequest $request, int $id): JsonResponse
    {
        try {
            $validated = $request->validated();
            $rol = $validated['rol'] ?? null;
            
            $usuarioData = $this->extractUsuarioDataForUpdate($validated);
            $roleData = $this->extractRoleData($validated, $rol);
            
            $usuario = $this->updateUsuario($id, $usuarioData, $roleData);

            return $this->successResponse($usuario, self::MSG_USUARIO_ACTUALIZADO);
        } catch (\Exception $e) {
            return $this->handleException($e, 'Error al actualizar usuario');
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $usuario = $this->usuarioService->getById($id);
            $this->authorize('delete', $usuario);

            $this->usuarioService->delete($id);

            return $this->successResponse(null, self::MSG_USUARIO_ELIMINADO);
        } catch (\Exception $e) {
            return $this->notFoundResponse(self::MSG_USUARIO_NO_ENCONTRADO);
        }
    }

    /**
     * Extraer datos del usuario para creación
     */
    private function extractUsuarioData(array $validated, ?string $rol): array
    {
        return [
            'nombre' => $validated['nombre'],
            'email' => $validated['email'],
            'telefono' => $validated['telefono'],
            'password' => $validated['password'],
            'rol' => $rol,
            'estado' => $validated['estado'] ?? 'activo',
        ];
    }

    /**
     * Extraer datos del usuario para actualización
     */
    private function extractUsuarioDataForUpdate(array $validated): array
    {
        $usuarioData = [
            'nombre' => $validated['nombre'] ?? null,
            'email' => $validated['email'] ?? null,
            'telefono' => $validated['telefono'] ?? null,
            'password' => $validated['password'] ?? null,
            'rol' => $validated['rol'] ?? null,
            'estado' => $validated['estado'] ?? null,
            'fecha_creacion' => $validated['fecha_creacion'] ?? null,
        ];
        
        return array_filter($usuarioData, fn($value) => $value !== null);
    }

    /**
     * Extraer datos específicos del rol
     */
    private function extractRoleData(array $validated, ?string $rol): array
    {
        if ($rol === null) {
            return [];
        }

        $roleData = match ($rol) {
            self::ROL_JUGADOR => [
                'fecha_nacimiento' => $validated['fecha_nacimiento'] ?? null,
                'posicion' => $validated['posicion'] ?? null,
                'estado' => $validated['jugador_estado'] ?? 'optimo',
                'equipo_id' => $validated['equipo_id'] ?? null,
                'acudiente_id' => $validated['acudiente_id'] ?? null,
            ],
            self::ROL_ENTRENADOR => [
                'licencia' => $validated['licencia'] ?? null,
                'años_experiencia' => $validated['años_experiencia'] ?? 0,
                'especialidad' => $validated['especialidad'] ?? null,
                'certificaciones' => $validated['certificaciones'] ?? null,
            ],
            self::ROL_ACUDIENTE => [
                'relacion' => $validated['relacion'] ?? null,
            ],
            default => [],
        };

        return array_filter($roleData, fn($value) => $value !== null);
    }

    /**
     * Crear usuario con o sin datos de rol
     */
    private function createUsuario(array $usuarioData, array $roleData, ?string $fotoUrl): Usuario
    {
        if (!empty($roleData) || $fotoUrl) {
            return $this->usuarioService->createWithRoleData($usuarioData, $roleData, $fotoUrl);
        }
        
        return $this->usuarioService->create($usuarioData);
    }

    /**
     * Actualizar usuario con o sin datos de rol
     */
    private function updateUsuario(int $id, array $usuarioData, array $roleData): Usuario
    {
        if (!empty($roleData)) {
            return $this->usuarioService->updateWithRoleData($id, $usuarioData, $roleData);
        }
        
        return $this->usuarioService->update($id, $usuarioData);
    }
}

