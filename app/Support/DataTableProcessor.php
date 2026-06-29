<?php

namespace App\Support;

use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Http\Request;

/**
 * Helper reusable untuk server-side processing DataTables.
 *
 * Alih-alih mengirim seluruh tabel ke browser (tidak mungkin untuk jutaan
 * baris), database hanya mengembalikan 1 halaman data sesuai start/length.
 */
class DataTableProcessor
{
    /**
     * @param  Builder   $query     Query yang SUDAH difilter.
     * @param  callable  $transform fn($model): array — bentuk 1 baris untuk JSON.
     * @param  array     $orderable Map index kolom DataTables -> nama kolom DB.
     */
    public static function make(
        Builder $query,
        Request $request,
        callable $transform,
        array $orderable = []
    ): array {
        $recordsFiltered = (clone $query)->toBase()->getCountForPagination();

        // Ordering aman: hanya kolom yang di-whitelist yang boleh di-sort.
        $order = $request->input('order.0');
        if ($order && isset($orderable[$order['column']])) {
            $direction = ($order['dir'] ?? 'asc') === 'desc' ? 'desc' : 'asc';
            $query->reorder($orderable[$order['column']], $direction);
        }

        $start  = max(0, (int) $request->input('start', 0));
        $length = (int) $request->input('length', 10);
        $length = ($length < 1 || $length > 200) ? 50 : $length; // batasi page size

        $rows = $query->skip($start)->take($length)->get();

        return [
            'draw'            => (int) $request->input('draw', 1),
            'recordsTotal'    => $recordsFiltered,
            'recordsFiltered' => $recordsFiltered,
            'data'            => $rows->map($transform)->values()->all(),
        ];
    }
}
