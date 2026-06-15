<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Exceptions\ValidateDeleteException;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\DB;

/**
 * @template TModel of BaseModel
 */
abstract class BaseRepository
{
    /**
     * Columns matched with ILIKE on a free-text "search" filter.
     *
     * @var list<string>
     */
    protected array $fieldSearchable = [];

    /**
     * Columns matched with a PostgreSQL full-text query (opt-in; needs a tsvector index).
     *
     * @var list<string>
     */
    protected array $fieldsFullText = [];

    /**
     * @return class-string<TModel>
     */
    abstract protected function model(): string;

    /**
     * @return Builder<TModel>
     */
    public function query(): Builder
    {
        $class = $this->model();

        /** @var Builder<TModel> $query */
        $query = (new $class)->newQuery();

        return $query;
    }

    /**
     * @return TModel|null
     */
    public function find(int|string $id): ?BaseModel
    {
        return $this->query()->find($id);
    }

    /**
     * @param  array<string, mixed>  $attributes
     * @return TModel
     */
    public function create(array $attributes): BaseModel
    {
        return DB::transaction(fn (): BaseModel => $this->query()->create($attributes));
    }

    /**
     * @param  TModel  $model
     * @param  array<string, mixed>  $attributes
     * @return TModel
     */
    public function update(BaseModel $model, array $attributes): BaseModel
    {
        return DB::transaction(function () use ($model, $attributes): BaseModel {
            $model->update($attributes);

            return $model->refresh();
        });
    }

    /**
     * @param  TModel  $model
     */
    public function delete(BaseModel $model): void
    {
        $this->ensureDeletable($model);

        DB::transaction(fn () => $model->delete());
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return Builder<TModel>
     */
    public function search(array $filters = []): Builder
    {
        $query = $this->query();
        $term = $filters['search'] ?? null;

        if (is_string($term) && $term !== '') {
            $this->applySearch($query, $term);
        }

        return $query;
    }

    /**
     * @param  Builder<TModel>  $query
     */
    protected function applySearch(Builder $query, string $term): void
    {
        if ($this->fieldsFullText !== []) {
            $query->whereFullText($this->fieldsFullText, $term);

            return;
        }

        $query->where(function (Builder $query) use ($term): void {
            foreach ($this->fieldSearchable as $field) {
                $query->orWhere($field, 'ILIKE', '%'.$term.'%');
            }
        });
    }

    /**
     * @param  TModel  $model
     */
    protected function ensureDeletable(BaseModel $model): void
    {
        foreach ($model->preventDeleteWhenHas() as $relation) {
            $relationQuery = $model->{$relation}();

            if ($relationQuery instanceof Relation && $relationQuery->exists()) {
                throw new ValidateDeleteException;
            }
        }
    }
}
