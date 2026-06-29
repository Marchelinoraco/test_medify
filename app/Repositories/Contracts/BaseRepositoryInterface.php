<?php

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Kontrak repository generik (reusable) untuk seluruh entity.
 *
 * Memisahkan akses data (Eloquent) dari business logic (Service) sehingga
 * implementasi penyimpanan bisa diganti tanpa menyentuh layer di atasnya.
 */
interface BaseRepositoryInterface
{
    public function all(array $columns = ['*']): Collection;

    public function paginate(int $perPage = 15, array $columns = ['*']): LengthAwarePaginator;

    public function find(int $id, array $relations = []): ?Model;

    public function create(array $attributes): Model;

    public function update(int $id, array $attributes): Model;

    public function delete(int $id): bool;
}
