<?php

namespace App\Models\Concerns;

trait ResolvesRouteBySlugOrId
{
    public function resolveRouteBindingQuery($query, $value, $field = null)
    {
        if ($field !== null) {
            return parent::resolveRouteBindingQuery($query, $value, $field);
        }

        return $query->where(function ($query) use ($value): void {
            $query->where('slug', $value);

            if (is_numeric($value)) {
                $query->orWhere('id', (int) $value);
            }
        });
    }
}
