<?php

namespace App\Exports;

use App\Models\MasterItem;
use Illuminate\Contracts\Database\Eloquent\Builder;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Common\Entity\Style\Style;
use OpenSpout\Writer\XLSX\Writer;

/**
 * Export Master Items ke XLSX menggunakan OpenSpout (streaming).
 *
 * Data ditulis per-chunk (chunkById) sehingga memori tetap konstan
 * meskipun data berjumlah jutaan baris — tidak memuat semua ke memori.
 */
class MasterItemsExcelExport
{
    private const HEADERS = [
        'No',
        'Nama Kategori',
        'Nama Items',
        'Nama Supplier',
        'Harga',
        'Laba',
        'Harga Jual',
    ];

    public function __construct(private readonly Builder $query)
    {
    }

    public function store(string $path): void
    {
        $writer = new Writer();
        $writer->openToFile($path);

        $headerStyle = (new Style())->withFontBold(true);
        $writer->addRow(Row::fromValuesWithStyle(self::HEADERS, $headerStyle));

        $no = 0;
        $this->query->chunkById(1000, function ($items) use (&$no, $writer) {
            /** @var MasterItem $item */
            foreach ($items as $item) {
                $no++;
                $writer->addRow(Row::fromValues([
                    $no,
                    $item->categories->pluck('nama')->implode(', '),
                    $item->nama,
                    $item->supplier,
                    $item->harga_beli,
                    $item->laba,
                    $item->harga_jual,
                ]));
            }
        });

        $writer->close();
    }
}
