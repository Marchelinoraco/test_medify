<?php

namespace App\Repositories\Eloquent;

use App\Models\MasterItem;
use App\Repositories\Contracts\MasterItemRepositoryInterface;
use Illuminate\Database\Eloquent\Builder;

class MasterItemRepository extends BaseRepository implements MasterItemRepositoryInterface
{
    public function __construct(MasterItem $model)
    {
        parent::__construct($model);
    }

    public function filtered(array $filters): Builder
    {
        return $this->model->newQuery()
            ->with('categories:id,nama,kode') // eager loading -> hindari N+1
            ->filter($filters)
            ->orderBy('id');
    }

    public function findByKode(string $kode, array $relations = []): ?MasterItem
    {
        return $this->model->newQuery()->with($relations)->where('kode', $kode)->first();
    }

    public function syncCategories(MasterItem $item, array $categoryIds): void
    {
        $item->categories()->sync($categoryIds);
    }
}
