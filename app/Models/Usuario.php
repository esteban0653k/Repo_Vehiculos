<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Tymon\JWTAuth\Contracts\JWTSubject;

class Usuario extends Authenticatable implements JWTSubject
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $table = 'usuarios';

    protected $fillable = [
        'role_id',
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Un usuario pertenece a un rol
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    // Un usuario puede registrar muchos vehículos
    public function vehiculos(): HasMany
    {
        return $this->hasMany(Vehiculos::class, 'usuario_id');
    }

    public function getRoleName(): ?string
    {
        return $this->role?->name;
    }

    public function getPermissions(): array
    {
        return $this->role?->permissions() ?? [];
    }

    public function hasPermission(string $permission): bool
    {
        $permissions = $this->getPermissions();

        return in_array('*', $permissions, true)
            || in_array($permission, $permissions, true);
    }

    public function hasRole(string $role): bool
    {
        return mb_strtolower(trim((string) $this->getRoleName()))
            === mb_strtolower(trim($role));
    }

    // Identificador utilizado por JWT
    public function getJWTIdentifier(): mixed
    {
        return $this->getKey();
    }

    // Información adicional del token
    public function getJWTCustomClaims(): array
    {
        return [
            'role' => $this->getRoleName(),
        ];
    }
}
