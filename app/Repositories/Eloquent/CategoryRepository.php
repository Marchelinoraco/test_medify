<?php

namespace App\Repositories\Eloquent;

use App\Models\Category;
use App\Repositories\Contracts\CategoryRepositoryInterface;
use Illuminate\Database\Eloquent\Builder;

class CategoryRepository extends BaseRepository implements CategoryRepositoryInterface
{
    public function __construct(Category $model)
    {
        parent::__construct($model);
    }

    public function filtered(array $filters): Builder
    {
        return $this->model->newQuery()
            ->withCount('masterItems')
            ->filter($filters)
            ->orderBy('id', 'desc');
    }

    public function findWithItems(int $id): ?Category
    {
        return $this->model->newQuery()
            ->with(['masterItems' => fn ($q) => $q->orderBy('nama')])
            ->find($id);
    }
}
