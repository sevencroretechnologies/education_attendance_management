<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Reusable list query pipeline: search, filter, soft-delete scope, sort, paginate.
 *
 * Usage:
 *   QueryPipeline::for(Model::query(), $request)
 *       ->search(['name', 'code'])
 *       ->filter(['status', 'department_id'])
 *       ->sort(['name', 'created_at'], '-created_at')
 *       ->paginate();
 */
class QueryPipeline
{
    private function __construct(
        private Builder $query,
        private Request $request,
    ) {}

    public static function for(Builder $query, Request $request): self
    {
        return new self($query, $request);
    }

    /** @param array<int, string> $columns */
    public function search(array $columns): self
    {
        $term = trim((string) $this->request->query('search', ''));
        if ($term !== '' && $columns !== []) {
            $this->query->where(function (Builder $q) use ($columns, $term) {
                foreach ($columns as $column) {
                    $q->orWhere($column, 'like', "%{$term}%");
                }
            });
        }

        return $this;
    }

    /** @param array<int, string> $allowed */
    public function filter(array $allowed): self
    {
        $filters = (array) $this->request->query('filter', []);
        foreach ($filters as $field => $value) {
            if (! in_array($field, $allowed, true) || $value === '' || $value === null) {
                continue;
            }
            if (is_array($value)) {
                $this->query->whereIn($field, $value);
            } else {
                $this->query->where($field, $value);
            }
        }

        // Soft-delete scope: ?filter[trashed]=with|only handled separately.
        $trashed = $this->request->query('trashed');
        if ($trashed === 'with') {
            $this->query->withTrashed();
        } elseif ($trashed === 'only') {
            $this->query->onlyTrashed();
        }

        return $this;
    }

    /**
     * @param  array<int, string>  $allowed
     */
    public function sort(array $allowed, string $default = '-id'): self
    {
        $sort = (string) $this->request->query('sort', $default);
        foreach (explode(',', $sort) as $field) {
            $field = trim($field);
            if ($field === '') {
                continue;
            }
            $direction = 'asc';
            if (str_starts_with($field, '-')) {
                $direction = 'desc';
                $field = substr($field, 1);
            }
            if (in_array($field, $allowed, true)) {
                $this->query->orderBy($field, $direction);
            }
        }

        return $this;
    }

    public function query(): Builder
    {
        return $this->query;
    }

    public function paginate(): LengthAwarePaginator
    {
        $perPage = (int) $this->request->query('per_page', 15);
        $perPage = max(1, min($perPage, 100));

        return $this->query->paginate($perPage)->appends($this->request->query());
    }
}
