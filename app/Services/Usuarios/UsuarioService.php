<?php

namespace App\Services\Usuarios;

use App\Models\Usuario\Usuario;
use App\Repositories\Usuarios\Contracts\UsuarioRepositoryInterface;
use App\Services\Usuarios\Contracts\UsuarioServiceInterface;
use App\Services\Jugadores\Contracts\JugadorServiceInterface;
use App\Services\Usuarios\Contracts\EntrenadorServiceInterface;
use App\Services\Usuarios\Contracts\AcudienteServiceInterface;
use App\Services\Usuarios\Contracts\FotoUsuarioServiceInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UsuarioService implements UsuarioServiceInterface
{
    public function __construct(
        private readonly UsuarioRepositoryInterface $usuarioRepository,
        private readonly JugadorServiceInterface $jugadorService,
        private readonly EntrenadorServiceInterface $entrenadorService,
        private readonly AcudienteServiceInterface $acudienteService,
        private readonly FotoUsuarioServiceInterface $fotoUsuarioService
    ) {
    }

    public function getAll(array $with = []): Collection
    {
        return $this->usuarioRepository->all($with);
    }

    public function getPaginated(int $perPage = 15, array $with = []): LengthAwarePaginator
    {
        return $this->usuarioRepository->paginate($perPage, $with);
    }

    public function getById(int $id, array $with = []): Usuario
    {
        $defaultWith = ['entrenador', 'jugador', 'acudiente'];
        $with = array_merge($defaultWith, $with);
        return $this->usuarioRepository->findOrFail($id, $with);
    }

    public function getByEmail(string $email, array $with = []): ?Usuario
    {
        return $this->usuarioRepository->findByEmail($email, $with);
    }

    public function getByRol(string $rol, array $with = []): Collection
    {
        return $this->usuarioRepository->findByRol($rol, $with);
    }

    public function create(array $data): Usuario
    {
        // Hash de la contraseña si está presente
        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        // Establecer fecha_creacion automáticamente con la fecha actual (zona horaria configurada en config/app.php)
        // No se debe recibir desde el frontend
        if (!isset($data['fecha_creacion'])) {
            $data['fecha_creacion'] = now()->format('Y-m-d');
        }

        // Establecer estado por defecto como 'activo' si no está presente
        if (!isset($data['estado'])) {
            $data['estado'] = 'activo';
        }

        return $this->usuarioRepository->create($data);
    }

    /**
     * Crear usuario completo con su registro específico según el rol y foto (con transacción)
     * Si falla cualquier parte, se hace rollback de la transacción completa
     */
    public function createWithRoleData(array $usuarioData, array $roleData = [], ?string $fotoUrl = null): Usuario
    {
        return DB::transaction(function () use ($usuarioData, $roleData, $fotoUrl) {
            // Crear el usuario
            $usuario = $this->create($usuarioData);
            
                // Crear registro específico según el rol
            $this->createRoleSpecificData($usuario, $roleData);
                
                // Crear foto si existe
                if ($fotoUrl) {
                    $this->fotoUsuarioService->create([
                        'usuario_id' => $usuario->id,
                        'url_foto' => $fotoUrl,
                    ]);
            }
            
            return $usuario;
        });
    }

    /**
     * Crear registro específico según el rol del usuario
     */
    private function createRoleSpecificData(Usuario $usuario, array $roleData): void
    {
        if (empty($roleData)) {
            return;
        }

        $roleData['usuario_id'] = $usuario->id;

        match ($usuario->rol) {
            'jugador' => $this->jugadorService->create($roleData),
            'entrenador' => $this->entrenadorService->create($roleData),
            'acudiente' => $this->acudienteService->create($roleData),
            default => null,
        };
    }

    public function update(int $id, array $data): Usuario
    {
        // Hash de la contraseña si está presente y no está vacía
        if (isset($data['password']) && !empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $this->usuarioRepository->update($id, $data);
        return $this->usuarioRepository->findOrFail($id);
    }

    /**
     * Actualizar usuario completo con su registro específico según el rol (con transacción)
     */
    public function updateWithRoleData(int $id, array $usuarioData, array $roleData = []): Usuario
    {
        return DB::transaction(function () use ($id, $usuarioData, $roleData) {
            // Obtener el usuario actual antes de actualizar para conocer su rol actual
            $usuarioActual = $this->getById($id);
            $rolActual = $usuarioActual->rol;
            $rolNuevo = $usuarioData['rol'] ?? $rolActual;
            
            // Actualizar el usuario
            $usuario = $this->update($id, $usuarioData);
            
            // Si cambió el rol, eliminar registros del rol anterior
            if ($rolActual !== $rolNuevo) {
                $this->deleteRoleSpecificData($usuarioActual);
            }
            
            // Actualizar o crear registro específico según el rol nuevo
            if (!empty($roleData)) {
                $this->updateOrCreateRoleSpecificData($usuario, $rolNuevo, $roleData);
            }
            
            // Recargar usuario con relaciones
            return $this->getById($id);
        });
    }

    /**
     * Eliminar registro específico del rol anterior
     */
    private function deleteRoleSpecificData(Usuario $usuario): void
    {
        match ($usuario->rol) {
            'jugador' => $usuario->jugador?->id ? $this->jugadorService->delete($usuario->jugador->id) : null,
            'entrenador' => $usuario->entrenador?->id ? $this->entrenadorService->delete($usuario->entrenador->id) : null,
            'acudiente' => $usuario->acudiente?->id ? $this->acudienteService->delete($usuario->acudiente->id) : null,
            default => null,
        };
    }

    /**
     * Actualizar o crear registro específico según el rol
     */
    private function updateOrCreateRoleSpecificData(Usuario $usuario, string $rol, array $roleData): void
    {
        match ($rol) {
            'jugador' => $this->updateOrCreateJugador($usuario, $roleData),
            'entrenador' => $this->updateOrCreateEntrenador($usuario, $roleData),
            'acudiente' => $this->updateOrCreateAcudiente($usuario, $roleData),
            default => null,
        };
    }

    /**
     * Actualizar o crear jugador
     */
    private function updateOrCreateJugador(Usuario $usuario, array $roleData): void
    {
        $jugador = $usuario->jugador;
        
        if ($jugador) {
            $jugadorData = $roleData;
            $jugadorData['estado'] = $roleData['jugador_estado'] ?? $jugador->estado;
            unset($jugadorData['jugador_estado']);
            $this->jugadorService->update($jugador->id, $jugadorData);
        } else {
            $jugadorData = $roleData;
            $jugadorData['usuario_id'] = $usuario->id;
            $jugadorData['estado'] = $roleData['jugador_estado'] ?? 'optimo';
            unset($jugadorData['jugador_estado']);
            $this->jugadorService->create($jugadorData);
        }
    }

    /**
     * Actualizar o crear entrenador
     */
    private function updateOrCreateEntrenador(Usuario $usuario, array $roleData): void
    {
        $entrenador = $usuario->entrenador;
        
        if ($entrenador) {
            $this->entrenadorService->update($entrenador->id, $roleData);
        } else {
            $entrenadorData = $roleData;
            $entrenadorData['usuario_id'] = $usuario->id;
            $this->entrenadorService->create($entrenadorData);
        }
    }

    /**
     * Actualizar o crear acudiente
     */
    private function updateOrCreateAcudiente(Usuario $usuario, array $roleData): void
    {
        $acudiente = $usuario->acudiente;
        
        if ($acudiente) {
            $this->acudienteService->update($acudiente->id, $roleData);
        } else {
            $acudienteData = $roleData;
            $acudienteData['usuario_id'] = $usuario->id;
            $this->acudienteService->create($acudienteData);
        }
    }

    public function delete(int $id): bool
    {
        return $this->usuarioRepository->delete($id);
    }

    public function search(array $filters, array $with = []): Collection
    {
        return $this->usuarioRepository->search($filters, $with);
    }
}
