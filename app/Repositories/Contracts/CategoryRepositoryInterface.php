<?php

namespace App\Repositories\Contracts;

use App\Models\Category;
use Illuminate\Database\Eloquent\Builder;

interface CategoryRepositoryInterface extends BaseRepositoryInterface
{
    public function filtered(array $filters): Builder;

    /**
     * Ambil 1 kategori beserta item-nya (untuk halaman view & PDF).
     */
    public function findWithItems(int $id): ?Category;
}
