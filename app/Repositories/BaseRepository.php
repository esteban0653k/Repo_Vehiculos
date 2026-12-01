<?php

namespace App\Repositories;

use App\Interfaces\BaseInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

abstract class BaseRepository implements BaseInterface
{
    public function __construct(protected Model $model) {}

    /**
     * Retrieve all records.
     *
     * @return Collection<int, Model>
     */
    public function getAll(): Collection
    {
        return $this->model->newQuery()->orderBy('id')->get();
    }

    /**
     * Find a record by its primary key.
     */
    public function getById(int|string $id): ?Model
    {
        return $this->model->newQuery()->find($id);
    }

    /**
     * Create a new record.
     *
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): Model
    {
        return $this->model->newQuery()->create($data);
    }

    /**
     * Update an existing record by its primary key.
     *
     * @param  array<string, mixed>  $data
     */
    public function update(int|string $id, array $data): ?Model
    {
        $record = $this->getById($id);

        if (! $record) {
            return null;
        }

        $record->update($data);

        return $record->fresh();
    }

    /**
     * Delete a record by its primary key.
     */
    public function delete(int|string $id): bool
    {
        $record = $this->getById($id);

        if (! $record) {
            return false;
        }

        return (bool) $record->delete();
    }
}
