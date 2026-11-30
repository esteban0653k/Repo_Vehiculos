<?php

namespace App\Interfaces;

use App\Models\Role;
use Illuminate\Database\Eloquent\Collection;

interface RoleInterface extends BaseInterface
{

    public function findByNombre(string $nombre): Collection;
    
}
