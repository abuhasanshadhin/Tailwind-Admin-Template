<?php

namespace App\QueryScopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Arr;

class LikeQuery
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        protected array|string $column,
        protected mixed $term,
    ) {
        //
    }

    public function __invoke(Builder $query)
    {
        $columns = Arr::wrap($this->column);

        if (filled($this->term) && filled($columns)) {
            $query->where(function (Builder $query) use ($columns) {
                foreach ($columns as $key => $column) {
                    $func = $key === 0 ? 'where' : 'orWhere';
                    $query->$func($column, 'like', "%{$this->term}%");
                }
            });
        }
    }
}
