<?php

namespace App\Providers;

use App\Repositories\Contracts\CategoryRepositoryInterface;
use App\Repositories\Contracts\MasterItemRepositoryInterface;
use App\Repositories\Eloquent\CategoryRepository;
use App\Repositories\Eloquent\MasterItemRepository;
use Illuminate\Support\ServiceProvider;

/**
 * Mengikat kontrak repository ke implementasi Eloquent-nya.
 * Berkat ini, Controller/Service cukup bergantung pada interface
 * (Dependency Inversion) — implementasi bisa diganti tanpa ubah pemanggil.
 */
class RepositoryServiceProvider extends ServiceProvider
{
    public array $bindings = [
        MasterItemRepositoryInterface::class => MasterItemRepository::class,
        CategoryRepositoryInterface::class   => CategoryRepository::class,
    ];

    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        //
    }
}
