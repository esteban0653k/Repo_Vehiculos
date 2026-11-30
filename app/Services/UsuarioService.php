<?php

namespace App\Services;

use App\Interfaces\UsuarioInterface;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class UsuarioService
{
    public function __construct(private UsuarioInterface $usuarioRepository) {}

    public function getAll(): Collection
    {
        return $this->usuarioRepository->getAll();
    }

    public function getById(int|string $id): ?User
    {
        $user = $this->usuarioRepository->getById($id);

        return $user instanceof User ? $user : null;
    }

    public function create(array $data): User
    {
        $user = $this->usuarioRepository->create($data);

        return $user;
    }

    public function update(int|string $id, array $data): ?User
    {
        $user = $this->usuarioRepository->update($id, $data);

        return $user instanceof User ? $user : null;
    }

    public function delete(int|string $id): bool
    {
        return $this->usuarioRepository->delete($id);
    }

    public function findByName(string $name): Collection
    {
        return $this->usuarioRepository->findByName($name);
    }
}
