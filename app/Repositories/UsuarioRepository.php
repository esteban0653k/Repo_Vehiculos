<?php

namespace App\Repositories;

use App\Interfaces\UsuarioInterface;
use App\Models\Usuario;
use Illuminate\Database\Eloquent\Collection;

class UsuarioRepository extends BaseRepository implements UsuarioInterface
{
    public function __construct(Usuario $usuario)
    {
        parent::__construct($usuario);
    }

    public function findByName(string $name): Collection
    {
        return $this->model->newQuery()
            ->where('name', 'LIKE', '%'.$name.'%')
            ->orderBy('id')
            ->get();
    }
}
