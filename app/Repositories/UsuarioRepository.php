<?php

namespace App\Repositories;

use App\Interfaces\UsuarioInterface;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class UsuarioRepository extends BaseRepository implements UsuarioInterface
{
    public function __construct(User $user)
    {
        parent::__construct($user);
    }

    public function findByName(string $name): Collection
    {
        return $this->model->newQuery()
            ->where('name', 'LIKE', '%'.$name.'%')
            ->orderBy('id')
            ->get();
    }
}
