<?php

namespace App\Interfaces;

use Illuminate\Database\Eloquent\Collection;

interface UsuarioInterface extends BaseInterface
{
    public function findByName(string $name): Collection;
}
