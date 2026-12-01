<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Role extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'roles';

    protected $fillable = [
        'name',
        'description',
    ];

    // Un rol puede pertenecer a muchos usuarios
    public function users(): HasMany
    {
        return $this->hasMany(Usuario::class, 'role_id');
    }

    // Obtener los permisos según el nombre del rol
    public function permissions(): array
    {
        if (!$this->name) {
            return [];
        }

        $nombreRol = mb_strtolower(trim($this->name));

        $permissions = config("rol.{$nombreRol}", []);

        return is_array($permissions) ? $permissions : [];
    }
}
