<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class MasterItem extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'kode',
        'nama',
        'foto',
        'harga_beli',
        'laba',
        'supplier',
        'jenis',
    ];

    protected $casts = [
        'harga_beli' => 'integer',
        'laba'       => 'integer',
    ];

    protected $appends = ['harga_jual', 'foto_url'];

    /**
     * Relasi many-to-many ke Kategori.
     */
    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class)->withTimestamps();
    }

    /**
     * Harga jual = harga beli + (harga beli * laba%) — dihitung di satu tempat
     * agar konsisten di seluruh aplikasi (view, export, pdf).
     */
    public function getHargaJualAttribute(): int
    {
        return (int) round($this->harga_beli + ($this->harga_beli * $this->laba / 100));
    }

    /**
     * URL foto siap pakai untuk <img>. Null bila belum ada foto.
     */
    public function getFotoUrlAttribute(): ?string
    {
        return $this->foto ? Storage::url($this->foto) : null;
    }

    /**
     * Scope filter terpusat & reusable untuk halaman index.
     *
     * Inilah perbaikan bug filter harga: filter min dan max kini INDEPENDEN —
     * boleh diisi salah satu saja, keduanya, atau tidak sama sekali.
     */
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['kode'] ?? null, fn ($q, $kode) => $q->where('kode', $kode))
            ->when($filters['nama'] ?? null, fn ($q, $nama) => $q->where('nama', 'LIKE', "%{$nama}%"))
            ->when(
                isset($filters['hargamin']) && $filters['hargamin'] !== '',
                fn ($q) => $q->where('harga_beli', '>=', (int) $filters['hargamin'])
            )
            ->when(
                isset($filters['hargamax']) && $filters['hargamax'] !== '',
                fn ($q) => $q->where('harga_beli', '<=', (int) $filters['hargamax'])
            )
            ->when(! empty($filters['kategori']), function ($q) use ($filters) {
                // Mendukung satu atau banyak kategori (filter item yang punya
                // salah satu dari kategori terpilih).
                $ids = array_filter((array) $filters['kategori']);
                $q->whereHas('categories', fn ($c) => $c->whereIn('categories.id', $ids));
            });
    }
}
