<?php

namespace App\Services;

use App\Interfaces\VehiculosInterface;
////////holas
class VehiculosService
{
    protected VehiculosInterface $vehiculosRepository;

    public function __construct(VehiculosInterface $vehiculosRepository)
    {
        $this->vehiculosRepository = $vehiculosRepository;
    }

    public function getAll()
    {
        return $this->vehiculosRepository->getAll();
    }

    public function getById(int $id)
    {
        return $this->vehiculosRepository->getById($id);
    }

    public function create(array $data)
    {
        return $this->vehiculosRepository->create($data);
    }

    public function update(int $id, array $data)
    {
        return $this->vehiculosRepository->update($id, $data);
    }

    public function delete(int $id)
    {
        return $this->vehiculosRepository->delete($id);
    }

    public function findByMarca(string $nombre_marca)
    {
        return $this->vehiculosRepository->findByMarca($nombre_marca);
    }

    public function findByPlaca(string $nombre_placa)
    {
        return $this->vehiculosRepository->findByPlaca($nombre_placa);
    }

    public function findByModelo(string $nombre_modelo)
    {
        return $this->vehiculosRepository->findByModelo($nombre_modelo);
    }

    public function findByUsuario(int $usuarioId)
    {
        return $this->vehiculosRepository->findByUsuario($usuarioId);
    }
}