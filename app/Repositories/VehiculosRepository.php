<?php

namespace App\Repositories;
//
use App\Models\Vehiculos;
use App\Interfaces\VehiculosInterface;

////holas
class VehiculosRepository extends BaseRepository implements VehiculosInterface
{
    public function __construct(Vehiculos $vehiculos)
    {
        parent::__construct($vehiculos);
    }

    public function findByMarca(string $marca)
    {
        return $this->model->where('marca', $marca)->get();
    }

    public function findByModelo(string $modelo)
    {
        return $this->model->where('modelo', $modelo)->get();
    }

    public function findByPlaca(string $placa)
    {
        return $this->model->where('placa', 'LIKE', '%' . $placa . '%')->get();
    }

    public function findByUsuario(int $usuarioId)
    {
        return $this->model->where('usuario_id', $usuarioId)->get();
    }
}