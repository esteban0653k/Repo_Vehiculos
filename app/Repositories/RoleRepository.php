<?php

namespace App\Repositories;

use App\Interfaces\RoleInterface;
use App\Models\Role;
use Illuminate\Database\Eloquent\Collection;

class RoleRepository extends BaseRepository implements RoleInterface
{
    public function __construct(Role $role)
    {
        parent::__construct($role);
    }

    public function findByNombre(string $nombre): Collection
    {
        return $this->model->newQuery()
            ->whereRaw('LOWER(nombre) LIKE ?', ['%'.mb_strtolower($nombre).'%'])
            ->orderBy('id')
            ->get();
    }

    
}
