<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;

abstract class BaseService
{
    abstract protected function model(): string;

    /** Columns (and dot-notation relation.column) to search with LIKE. */
    protected array $searchable = [];

    /** Equality filters: ['request_key' => 'db_column'] or ['column']. */
    protected array $filterable = [];

    /** Columns the caller is allowed to sort by. */
    protected array $sortable = ['created_at', 'updated_at'];

    /** Relations always eager-loaded on paginate(). */
    protected array $defaultWith = [];

    /** Relations always counted on paginate(). */
    protected array $defaultWithCount = [];

    protected string $defaultSort  = 'created_at';
    protected string $defaultOrder = 'desc';

    /** Column used for date_from / date_to filters. */
    protected string $dateColumn = 'created_at';

    /**
     * Paginate the model with optional search, filters, eager-loads, and sorting.
     *
     * @param  array<string>  $with   Additional relations to eager-load (merged with $defaultWith).
     */
    public function paginate(
        int $perPage    = 15,
        string $search  = '',
        array $filters  = [],
        array $with     = [],
        ?string $sort   = null,
        string $order   = 'desc',
    ): LengthAwarePaginator {
        $model     = $this->model();
        $with      = array_unique(array_merge($this->defaultWith, $with));
        $withCount = $this->defaultWithCount;

        return $model::query()
            ->when($with,      fn (Builder $q) => $q->with($with))
            ->when($withCount, fn (Builder $q) => $q->withCount($withCount))
            ->when(trim($search) !== '', fn (Builder $q) => $this->applySearch($q, trim($search)))
            ->tap(fn (Builder $q) => $this->applyFilters($q, $filters))
            ->orderBy($this->resolveSort($sort), $this->resolveOrder($order))
            ->paginate($perPage);
    }

    /**
     * Paginate a named relationship on a given model instance.
     *
     * Supports the same search / filter / sort / eager-load options as paginate(),
     * but operates on a HasMany / BelongsToMany / etc. query instead of the root model.
     */
    public function paginateRelation(
        Model $model,
        string $relation,
        int $perPage    = 15,
        string $search  = '',
        array $filters  = [],
        array $with     = [],
        ?string $sort   = null,
        string $order   = 'desc',
    ): LengthAwarePaginator {
        return $model->{$relation}()
            ->when($with, fn (Builder $q) => $q->with($with))
            ->when(trim($search) !== '', fn (Builder $q) => $this->applySearch($q, trim($search)))
            ->tap(fn (Builder $q) => $this->applyFilters($q, $filters))
            ->orderBy($this->resolveSort($sort), $this->resolveOrder($order))
            ->paginate($perPage);
    }

    /**
     * Apply LIKE search across $searchable columns.
     *
     * Dot notation (e.g. 'category.name' or 'items.product.name') resolves to
     * orWhereHas on the relation, keeping nested searches safe and readable.
     */
    protected function applySearch(Builder $query, string $search): Builder
    {
        if (empty($this->searchable)) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($search) {
            foreach ($this->searchable as $column) {
                if (str_contains($column, '.')) {
                    $lastDot  = strrpos($column, '.');
                    $relation = substr($column, 0, $lastDot);
                    $col      = substr($column, $lastDot + 1);
                    $q->orWhereHas($relation, fn (Builder $r) => $r->where($col, 'like', "%{$search}%"));
                } else {
                    $q->orWhere($column, 'like', "%{$search}%");
                }
            }
        });
    }

    /**
     * Apply equality and date-range filters.
     *
     * $filterable entries are applied as exact matches.
     * date_from / date_to are applied against $dateColumn.
     */
    protected function applyFilters(Builder $query, array $filters): Builder
    {
        foreach ($this->filterable as $key => $column) {
            $field = is_int($key) ? $column : $key;
            if (isset($filters[$field]) && $filters[$field] !== '') {
                $query->where($column, $filters[$field]);
            }
        }

        if (!empty($filters['date_from'])) {
            $query->whereDate($this->dateColumn, '>=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $query->whereDate($this->dateColumn, '<=', $filters['date_to']);
        }

        return $query;
    }

    private function resolveSort(?string $sort): string
    {
        if ($sort !== null && $sort !== '' && in_array($sort, $this->sortable, true)) {
            return $sort;
        }

        return $this->defaultSort;
    }

    private function resolveOrder(string $order): string
    {
        return strtolower($order) === 'asc' ? 'asc' : 'desc';
    }
}
