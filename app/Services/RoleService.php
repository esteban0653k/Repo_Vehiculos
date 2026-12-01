<?php

namespace App\Services;

use App\Interfaces\RoleInterface;
use App\Models\Role;
use Illuminate\Database\Eloquent\Collection;

class RoleService
{
    public function __construct(private RoleInterface $roleRepository) {}

    public function getAll(): Collection
    {
        return $this->roleRepository->getAll();
    }

    public function getById(int|string $id): ?Role
    {
        $role = $this->roleRepository->getById($id);

        return $role instanceof Role ? $role : null;
    }

    public function create(array $data): Role
    {
        return $this->roleRepository->create($data);
    }

    public function update(int|string $id, array $data): ?Role
    {
        $role = $this->roleRepository->update($id, $data);

        return $role instanceof Role ? $role : null;
    }

    public function delete(int|string $id): bool
    {
        return $this->roleRepository->delete($id);
    }

    public function findByNombre(string $nombre): Collection
    {
        return $this->roleRepository->findByNombre($nombre);
    }
}
