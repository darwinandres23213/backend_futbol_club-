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
     * Si falla cualquier parte, se hace rollback de todo
     */
    public function createWithRoleData(array $usuarioData, array $roleData = [], ?string $fotoUrl = null): Usuario
    {
        return DB::transaction(function () use ($usuarioData, $roleData, $fotoUrl) {
            // Crear el usuario
            $usuario = $this->create($usuarioData);
            
            try {
                // Crear registro específico según el rol
                if ($usuario->rol === 'jugador' && !empty($roleData)) {
                    $roleData['usuario_id'] = $usuario->id;
                    $this->jugadorService->create($roleData);
                } elseif ($usuario->rol === 'entrenador' && !empty($roleData)) {
                    $roleData['usuario_id'] = $usuario->id;
                    $this->entrenadorService->create($roleData);
                } elseif ($usuario->rol === 'acudiente' && !empty($roleData)) {
                    $roleData['usuario_id'] = $usuario->id;
                    $this->acudienteService->create($roleData);
                }
                
                // Crear foto si existe
                if ($fotoUrl) {
                    $this->fotoUsuarioService->create([
                        'usuario_id' => $usuario->id,
                        'url_foto' => $fotoUrl,
                        // fecha_subida se establece automáticamente en el servicio
                    ]);
                }
            } catch (\Exception $e) {
                // Si falla la creación del registro específico o la foto, la transacción hará rollback automáticamente
                // Lanzar excepción para que el controlador maneje el error y el frontend pueda eliminar el archivo
                throw $e;
            }
            
            return $usuario;
        });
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

    public function delete(int $id): bool
    {
        return $this->usuarioRepository->delete($id);
    }

    public function search(array $filters, array $with = []): Collection
    {
        return $this->usuarioRepository->search($filters, $with);
    }
}

