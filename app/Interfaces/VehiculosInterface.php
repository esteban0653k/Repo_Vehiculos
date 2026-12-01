<?php

namespace App\Interfaces;
use App\Models\Vehiculos;
/////holas
interface VehiculosInterface extends BaseInterface
{

public function findByMarca(string $marca);
public function findByModelo(string $modelo);
public function findByPlaca(string $placa);
public function findByUsuario(int $usuario_id);

}
