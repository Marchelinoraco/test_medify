<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Detail Kategori - {{ $category->nama }}</title>
    <style>
        * { font-family: DejaVu Sans, sans-serif; }
        body { font-size: 12px; color: #222; margin: 0 25px; }

        h1 { font-size: 18px; margin-bottom: 4px; }
        .meta { margin-bottom: 16px; }
        .meta td { padding: 2px 6px; vertical-align: top; }
        .meta th { text-align: left; padding: 2px 6px; width: 120px; }

        table.items { width: 100%; border-collapse: collapse; margin-top: 8px; }
        table.items th, table.items td { border: 1px solid #999; padding: 6px 8px; }
        table.items th { background: #f0f0f0; text-align: left; }
        table.items td.num { text-align: right; }

        /* Footer fixed -> muncul di setiap halaman, berisi tanggal & waktu cetak */
        .footer {
            position: fixed;
            bottom: -20px;
            left: 0;
            right: 0;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ccc;
            padding-top: 4px;
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="footer">
        Dicetak pada: {{ $printedAt->format('d-m-Y H:i:s') }} WIB
    </div>

    <h1>Detail Kategori Item</h1>

    <table class="meta">
        <tr>
            <th>Nama Kategori</th>
            <td>: {{ $category->nama }}</td>
        </tr>
        <tr>
            <th>Kode Kategori</th>
            <td>: {{ $category->kode }}</td>
        </tr>
        <tr>
            <th>Jumlah Item</th>
            <td>: {{ $category->masterItems->count() }}</td>
        </tr>
    </table>

    <h3>Daftar Item</h3>
    <table class="items">
        <thead>
            <tr>
                <th style="width: 35px;">No</th>
                <th>Kode</th>
                <th>Nama Item</th>
                <th>Jenis</th>
                <th>Supplier</th>
                <th>Harga Beli</th>
                <th>Harga Jual</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($category->masterItems as $i => $item)
                <tr>
                    <td class="num">{{ $i + 1 }}</td>
                    <td>{{ $item->kode }}</td>
                    <td>{{ $item->nama }}</td>
                    <td>{{ $item->jenis }}</td>
                    <td>{{ $item->supplier }}</td>
                    <td class="num">{{ number_format($item->harga_beli, 0, ',', '.') }}</td>
                    <td class="num">{{ number_format($item->harga_jual, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center;">Belum ada item pada kategori ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
