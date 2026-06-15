<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\BaseModel;
use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Builder;

/**
 * @template TModel of BaseModel
 */
abstract class BaseService
{
    /**
     * @return BaseRepository<TModel>
     */
    abstract protected function repo(): BaseRepository;

    /**
     * @return TModel|null
     */
    public function find(int|string $id): ?BaseModel
    {
        return $this->repo()->find($id);
    }

    /**
     * @param  array<string, mixed>  $attributes
     * @return TModel
     */
    public function create(array $attributes): BaseModel
    {
        return $this->repo()->create($attributes);
    }

    /**
     * @param  TModel  $model
     * @param  array<string, mixed>  $attributes
     * @return TModel
     */
    public function update(BaseModel $model, array $attributes): BaseModel
    {
        return $this->repo()->update($model, $attributes);
    }

    /**
     * @param  TModel  $model
     */
    public function delete(BaseModel $model): void
    {
        $this->repo()->delete($model);
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return Builder<TModel>
     */
    public function search(array $filters = []): Builder
    {
        return $this->repo()->search($filters);
    }
}
