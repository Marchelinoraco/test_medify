<?php

namespace App\Repositories\Contracts;

use App\Models\MasterItem;
use Illuminate\Database\Eloquent\Builder;

interface MasterItemRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * Query yang sudah difilter & eager-load kategori.
     * Mengembalikan Builder agar bisa dipaginate (server-side) atau
     * di-chunk untuk export tanpa memuat jutaan baris ke memori sekaligus.
     */
    public function filtered(array $filters): Builder;

    public function findByKode(string $kode, array $relations = []): ?MasterItem;

    public function syncCategories(MasterItem $item, array $categoryIds): void;
}
