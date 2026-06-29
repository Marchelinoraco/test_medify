<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'nama',
        'kode',
    ];

    /**
     * Relasi many-to-many ke Master Items.
     */
    public function masterItems(): BelongsToMany
    {
        return $this->belongsToMany(MasterItem::class)->withTimestamps();
    }

    /**
     * Scope filter reusable untuk halaman index kategori (nama & kode).
     */
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['nama'] ?? null, fn ($q, $nama) => $q->where('nama', 'LIKE', "%{$nama}%"))
            ->when($filters['kode'] ?? null, fn ($q, $kode) => $q->where('kode', 'LIKE', "%{$kode}%"));
    }
}
