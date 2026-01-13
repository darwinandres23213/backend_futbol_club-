<?php

namespace App\Services\Pagos;

use App\Models\Pago\PagoJugador;
use App\Repositories\Pagos\Contracts\PagoJugadorRepositoryInterface;
use App\Services\Pagos\Contracts\PagoJugadorServiceInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Carbon\Carbon;

class PagoJugadorService implements PagoJugadorServiceInterface
{
    public function __construct(
        private readonly PagoJugadorRepositoryInterface $pagoJugadorRepository
    ) {
    }

    public function getAll(array $with = []): Collection
    {
        $defaultWith = ['jugador', 'cuota'];
        $with = array_merge($defaultWith, $with);
        return $this->pagoJugadorRepository->all($with);
    }

    public function getPaginated(int $perPage = 15, array $with = []): LengthAwarePaginator
    {
        $defaultWith = ['jugador', 'cuota'];
        $with = array_merge($defaultWith, $with);
        return $this->pagoJugadorRepository->paginate($perPage, $with);
    }

    public function getById(int $id, array $with = []): PagoJugador
    {
        $defaultWith = ['jugador', 'cuota'];
        $with = array_merge($defaultWith, $with);
        return $this->pagoJugadorRepository->findOrFail($id, $with);
    }

    public function getByJugador(int $jugadorId, array $with = []): Collection
    {
        $defaultWith = ['jugador', 'cuota'];
        $with = array_merge($defaultWith, $with);
        return $this->pagoJugadorRepository->findByJugador($jugadorId, $with);
    }

    public function getByCuota(int $cuotaId, array $with = []): Collection
    {
        $defaultWith = ['jugador', 'cuota'];
        $with = array_merge($defaultWith, $with);
        return $this->pagoJugadorRepository->findByCuota($cuotaId, $with);
    }

    public function getByMesAnio(int $mes, int $anio, array $with = []): Collection
    {
        $defaultWith = ['jugador', 'cuota'];
        $with = array_merge($defaultWith, $with);
        return $this->pagoJugadorRepository->findByMesAnio($mes, $anio, $with);
    }

    public function getByJugadorMesAnio(int $jugadorId, int $mes, int $anio, array $with = []): ?PagoJugador
    {
        $defaultWith = ['jugador', 'cuota'];
        $with = array_merge($defaultWith, $with);
        return $this->pagoJugadorRepository->findByJugadorMesAnio($jugadorId, $mes, $anio, $with);
    }

    public function getByEstado(string $estado, array $with = []): Collection
    {
        $defaultWith = ['jugador', 'cuota'];
        $with = array_merge($defaultWith, $with);
        return $this->pagoJugadorRepository->findByEstado($estado, $with);
    }

    public function create(array $data): PagoJugador
    {
        $this->validateMesAnio($data);

        // Establecer fecha_pago si no está presente
        if (!isset($data['fecha_pago'])) {
            $data['fecha_pago'] = Carbon::now();
        }

        return $this->pagoJugadorRepository->create($data);
    }

    public function update(int $id, array $data): PagoJugador
    {
        $this->validateMesAnio($data);

        $this->pagoJugadorRepository->update($id, $data);
        return $this->pagoJugadorRepository->findOrFail($id);
    }

    private function validateMesAnio(array $data): void
    {
        if (isset($data['mes']) && ($data['mes'] < 1 || $data['mes'] > 12)) {
            throw new \InvalidArgumentException('El mes debe estar entre 1 y 12');
        }

        if (isset($data['anio']) && $data['anio'] < 2000) {
            throw new \InvalidArgumentException('El año debe ser válido');
        }
    }

    public function delete(int $id): bool
    {
        return $this->pagoJugadorRepository->delete($id);
    }

    public function search(array $filters, array $with = []): Collection
    {
        $defaultWith = ['jugador', 'cuota'];
        $with = array_merge($defaultWith, $with);
        return $this->pagoJugadorRepository->search($filters, $with);
    }
}

