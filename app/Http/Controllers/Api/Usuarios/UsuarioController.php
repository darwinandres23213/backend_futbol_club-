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

    public function __construct(
        private readonly UsuarioServiceInterface $usuarioService
    ) {
    }

    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Usuario::class);

        $perPage = $request->get('per_page', 15);
        $usuarios = $this->usuarioService->getPaginated($perPage);

        return $this->successResponse($usuarios, 'Usuarios obtenidos exitosamente');
    }

    public function show(int $id): JsonResponse
    {
        try {
            $usuario = $this->usuarioService->getById($id);
            $this->authorize('view', $usuario);

            return $this->successResponse($usuario, 'Usuario obtenido exitosamente');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Usuario no encontrado');
        }
    }

    public function store(StoreUsuarioRequest $request): JsonResponse
    {
        try {
            $validated = $request->validated();
            $rol = $validated['rol'] ?? null;
            
            // Separar datos del usuario de los datos específicos del rol
            // fecha_creacion se establece automáticamente en UsuarioService::create()
            $usuarioData = [
                'nombre' => $validated['nombre'],
                'email' => $validated['email'],
                'telefono' => $validated['telefono'],
                'password' => $validated['password'],
                'rol' => $rol,
                'estado' => $validated['estado'] ?? 'activo',
                // No incluir fecha_creacion aquí, se establece automáticamente en el servicio
            ];
            
            $roleData = [];
            
            // Extraer datos específicos según el rol
            if ($rol === 'jugador') {
                $roleData = [
                    'nombre_completo' => $validated['nombre_completo'] ?? null,
                    'fecha_nacimiento' => $validated['fecha_nacimiento'] ?? null,
                    // La edad se calcula automáticamente en el servicio, no se envía desde el frontend
                    'posicion' => $validated['posicion'] ?? null,
                    'estado' => $validated['jugador_estado'] ?? 'optimo',
                    'equipo_id' => $validated['equipo_id'] ?? null,
                    'acudiente_id' => $validated['acudiente_id'] ?? null,
                ];
                // Eliminar campos null
                $roleData = array_filter($roleData, fn($value) => $value !== null);
            } elseif ($rol === 'entrenador') {
                $roleData = [
                    'licencia' => $validated['licencia'] ?? null,
                    'años_experiencia' => $validated['años_experiencia'] ?? 0,
                    'especialidad' => $validated['especialidad'] ?? null,
                    'certificaciones' => $validated['certificaciones'] ?? null,
                ];
                $roleData = array_filter($roleData, fn($value) => $value !== null);
            } elseif ($rol === 'acudiente') {
                $roleData = [
                    'relacion' => $validated['relacion'] ?? null,
                ];
                $roleData = array_filter($roleData, fn($value) => $value !== null);
            }
            
            // Obtener foto URL si existe
            $fotoUrl = $validated['foto_url'] ?? null;
            
            // Usar el método con transacción si hay datos del rol o foto
            if ((!empty($roleData) || $fotoUrl) && method_exists($this->usuarioService, 'createWithRoleData')) {
                $usuario = $this->usuarioService->createWithRoleData($usuarioData, $roleData, $fotoUrl);
            } else {
                $usuario = $this->usuarioService->create($usuarioData);
            }

            return $this->successResponse($usuario, 'Usuario creado exitosamente', 201);
        } catch (\Exception $e) {
            return $this->errorResponse('Error al crear usuario: ' . $e->getMessage(), 500);
        }
    }

    public function update(UpdateUsuarioRequest $request, int $id): JsonResponse
    {
        try {
            $usuario = $this->usuarioService->update($id, $request->validated());

            return $this->successResponse($usuario, 'Usuario actualizado exitosamente');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Usuario no encontrado');
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $usuario = $this->usuarioService->getById($id);
            $this->authorize('delete', $usuario);

            $this->usuarioService->delete($id);

            return $this->successResponse(null, 'Usuario eliminado exitosamente');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Usuario no encontrado');
        }
    }
}

