<?php

namespace App\ModelFilters;

use EloquentFilter\ModelFilter;

class PostFilter extends ModelFilter
{
    public $relations = [];

    public function title($title)
    {
        return $this->where('title', 'like', "%{$title}%");
    }
}
