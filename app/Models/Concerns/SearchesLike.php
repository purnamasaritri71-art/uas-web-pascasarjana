<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

trait SearchesLike
{
    public function scopeSearch(Builder $query, ?string $term, array $columns): Builder
    {
        $term = trim((string) $term);

        if ($term === '') {
            return $query;
        }

        $pattern = '%'.$term.'%';

        return $query->where(function (Builder $query) use ($columns, $pattern): void {
            foreach (array_values($columns) as $index => $column) {
                $query->{$index === 0 ? 'whereLike' : 'orWhereLike'}($column, $pattern);
            }
        });
    }
}
