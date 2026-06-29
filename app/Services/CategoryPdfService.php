<?php

namespace App\Services;

use App\Models\Category;
use Barryvdh\DomPDF\Facade\Pdf;
use Barryvdh\DomPDF\PDF as PdfInstance;

/**
 * Membungkus pembuatan PDF detail kategori (DomPDF).
 * Dipisah dari controller agar logika presentasi mudah diuji & dipakai ulang.
 */
class CategoryPdfService
{
    public function make(Category $category): PdfInstance
    {
        return Pdf::loadView('categories.pdf.detail', [
            'category'   => $category,
            'printedAt'  => now(),
        ])->setPaper('a4', 'portrait');
    }

    public function fileName(Category $category): string
    {
        return 'kategori-' . str($category->kode)->slug() . '.pdf';
    }
}
