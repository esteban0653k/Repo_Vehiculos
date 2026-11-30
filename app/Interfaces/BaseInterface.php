<?php

namespace App\Interfaces;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

interface BaseInterface
{
    /**
     * Retrieve all records.
     *
     * @return Collection<int, Model>
     */
    public function getAll(): Collection;

    /**
     * Find a record by its primary key.
     */
    public function getById(int|string $id): ?Model;

    /**
     * Create a new record.
     *
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): Model;

    /**
     * Update an existing record by its primary key.
     *
     * @param  array<string, mixed>  $data
     */
    public function update(int|string $id, array $data): ?Model;

    /**
     * Delete a record by its primary key.
     */
    public function delete(int|string $id): bool;
}
