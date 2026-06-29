<?php

namespace App\Http\Controllers;

use App\Http\Requests\Category\CategoryRequest;
use App\Services\CategoryPdfService;
use App\Services\CategoryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function __construct(
        private readonly CategoryService $service,
        private readonly CategoryPdfService $pdfService,
    ) {
    }

    public function index()
    {
        return view('categories.index.index');
    }

    /**
     * Endpoint server-side DataTables (filter nama & kode).
     */
    public function search(Request $request): JsonResponse
    {
        return response()->json($this->service->datatable($request));
    }

    public function formView(string $method, int $id = 0)
    {
        $category = $method === 'new' ? null : $this->service->findWithItems($id);
        abort_if($method !== 'new' && ! $category, 404);

        return view('categories.form.index', [
            'method'   => $method,
            'category' => $category,
        ]);
    }

    public function formSubmit(CategoryRequest $request, string $method, int $id = 0)
    {
        $data = $request->validated();

        if ($method === 'new') {
            $this->service->store($data);
            $message = 'Kategori berhasil ditambahkan.';
        } else {
            $this->service->update($id, $data);
            $message = 'Kategori berhasil diperbarui.';
        }

        return redirect('categories')->with('success', $message);
    }

    public function singleView(int $id)
    {
        $category = $this->service->findWithItems($id);
        abort_if(! $category, 404);

        return view('categories.single.index', ['category' => $category]);
    }

    /**
     * Download PDF detail kategori (nama, kode, tabel item, footer waktu cetak).
     */
    public function downloadPdf(int $id)
    {
        $category = $this->service->findWithItems($id);
        abort_if(! $category, 404);

        $pdf = $this->pdfService->make($category);

        return $pdf->download($this->pdfService->fileName($category));
    }

    public function delete(int $id)
    {
        $this->service->delete($id);

        return redirect('categories')->with('success', 'Kategori berhasil dihapus.');
    }
}
