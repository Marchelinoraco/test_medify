<?php

namespace App\Services;

use App\Models\Category;
use App\Repositories\Contracts\CategoryRepositoryInterface;
use App\Support\DataTableProcessor;
use Illuminate\Http\Request;

class CategoryService
{
    public function __construct(
        private readonly CategoryRepositoryInterface $repository
    ) {
    }

    public function datatable(Request $request): array
    {
        $query = $this->repository->filtered($request->only(['nama', 'kode']));

        return DataTableProcessor::make(
            $query,
            $request,
            fn (Category $category) => [
                'id'          => $category->id,
                'nama'        => $category->nama,
                'kode'        => $category->kode,
                'items_count' => $category->master_items_count,
            ],
            orderable: [0 => 'nama', 1 => 'kode'],
        );
    }

    public function findWithItems(int $id): ?Category
    {
        return $this->repository->findWithItems($id);
    }

    public function store(array $data): Category
    {
        return $this->repository->create($data);
    }

    public function update(int $id, array $data): Category
    {
        return $this->repository->update($id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->repository->delete($id);
    }
}
