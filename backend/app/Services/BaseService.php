<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

/**
 * Generic CRUD building block shared by all domain services. Concrete services
 * declare the model class and may override hooks for module-specific behaviour.
 */
abstract class BaseService
{
    /** @return class-string<Model> */
    abstract protected function model(): string;

    public function query(): Builder
    {
        return $this->model()::query();
    }

    public function find(int $id): Model
    {
        return $this->query()->findOrFail($id);
    }

    public function findWithTrashed(int $id): Model
    {
        return $this->query()->withTrashed()->findOrFail($id);
    }

    public function create(array $data): Model
    {
        return DB::transaction(fn () => $this->model()::create($data)->refresh());
    }

    public function update(Model $model, array $data): Model
    {
        return DB::transaction(function () use ($model, $data) {
            $model->update($data);

            return $model->refresh();
        });
    }

    public function delete(Model $model): void
    {
        DB::transaction(fn () => $model->delete());
    }

    public function restore(int $id): Model
    {
        return DB::transaction(function () use ($id) {
            $model = $this->findWithTrashed($id);
            $model->restore();

            return $model;
        });
    }

    public function forceDelete(int $id): void
    {
        DB::transaction(function () use ($id) {
            $this->findWithTrashed($id)->forceDelete();
        });
    }

    public function setStatus(Model $model, bool $status): Model
    {
        return DB::transaction(function () use ($model, $status) {
            $model->update(['status' => $status]);

            return $model->refresh();
        });
    }
}
