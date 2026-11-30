<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    use HasFactory;

    protected $table = 'roles';

    protected $fillable = [
        'nombre',
        'descripcion',
    ];

    
    public function usuarios(): HasMany
    {
        return $this->hasMany(usuarios::class, 'role_id');
    }

    public function permissions(): array
    {
        if (! $this->nombre) {
            return [];
        }

        $permissions = config('rol.'.strtolower($this->nombre), []);

        return is_array($permissions) ? $permissions : [];
    }
}
