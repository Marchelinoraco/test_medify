<?php

namespace App\Services;

use App\Models\MasterItem;
use App\Repositories\Contracts\MasterItemRepositoryInterface;
use App\Support\DataTableProcessor;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class MasterItemService
{
    private const FOTO_DIR  = 'master-items';
    private const FOTO_DISK = 'public';

    public function __construct(
        private readonly MasterItemRepositoryInterface $repository
    ) {
    }

    /**
     * Data untuk DataTables server-side (scalable untuk jutaan baris).
     */
    public function datatable(Request $request): array
    {
        $query = $this->repository->filtered($this->filtersFrom($request));

        return DataTableProcessor::make(
            $query,
            $request,
            fn (MasterItem $item) => [
                'id'         => $item->id,
                'kode'       => $item->kode,
                'nama'       => $item->nama,
                'jenis'      => $item->jenis,
                'harga_beli' => $item->harga_beli,
                'harga_jual' => $item->harga_jual,
                'supplier'   => $item->supplier,
                'kategori'   => $item->categories->pluck('nama')->implode(', '),
            ],
            // whitelist kolom yang boleh di-sort
            orderable: [0 => 'kode', 1 => 'nama', 2 => 'jenis', 3 => 'harga_beli', 5 => 'supplier'],
        );
    }

    /**
     * Builder siap di-chunk untuk export (tidak memuat semua ke memori).
     */
    public function exportQuery(Request $request): Builder
    {
        return $this->repository->filtered($this->filtersFrom($request));
    }

    public function store(array $data, ?UploadedFile $foto = null): MasterItem
    {
        return DB::transaction(function () use ($data, $foto) {
            $data['kode'] = $this->generateKode();

            if ($foto) {
                $data['foto'] = $foto->store(self::FOTO_DIR, self::FOTO_DISK);
            }

            $categories = $data['categories'] ?? [];
            unset($data['categories']);

            $item = $this->repository->create($data);
            $this->repository->syncCategories($item, $categories);

            return $item;
        });
    }

    public function update(int $id, array $data, ?UploadedFile $foto = null): MasterItem
    {
        return DB::transaction(function () use ($id, $data, $foto) {
            $existing = $this->repository->find($id);

            if ($foto) {
                // Hapus foto lama agar storage tidak menumpuk.
                if ($existing?->foto) {
                    Storage::disk(self::FOTO_DISK)->delete($existing->foto);
                }
                $data['foto'] = $foto->store(self::FOTO_DIR, self::FOTO_DISK);
            }

            $categories = $data['categories'] ?? [];
            unset($data['categories'], $data['kode']); // kode tidak boleh diubah

            $item = $this->repository->update($id, $data);
            $this->repository->syncCategories($item, $categories);

            return $item;
        });
    }

    /**
     * Soft delete — data tetap tersimpan di database (keamanan/audit).
     */
    public function delete(int $id): bool
    {
        return $this->repository->delete($id);
    }

    public function findById(int $id): ?MasterItem
    {
        return $this->repository->find($id, ['categories']);
    }

    public function findByKode(string $kode): ?MasterItem
    {
        return $this->repository->findByKode($kode, ['categories']);
    }

    /**
     * Generator kode unik berbasis id terakhir (aman terhadap penghapusan).
     */
    private function generateKode(): string
    {
        $nextId = (int) (MasterItem::withTrashed()->max('id') ?? 0) + 1;

        return str_pad((string) $nextId, 5, '0', STR_PAD_LEFT);
    }

    private function filtersFrom(Request $request): array
    {
        return $request->only(['kode', 'nama', 'hargamin', 'hargamax', 'kategori']);
    }
}
