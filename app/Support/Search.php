<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Builder;

class Search
{
    /** Case-insensitive "contains" search over several columns, safe against % and _ in the term. */
    public static function apply(Builder $query, string $term, array $columns): Builder
    {
        $term = trim($term);
        if ($term === '') {
            return $query;
        }
        // "!" is the escape character because it behaves the same in MySQL and SQLite.
        $like = '%'.str_replace(['!', '%', '_'], ['!!', '!%', '!_'], mb_substr($term, 0, 80)).'%';

        return $query->where(function (Builder $q) use ($columns, $like) {
            foreach ($columns as $column) {
                $q->orWhereRaw($q->getQuery()->getGrammar()->wrap($q->qualifyColumn($column))." like ? escape '!'", [$like]);
            }
        });
    }
}
