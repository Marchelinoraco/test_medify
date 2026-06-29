<?php

namespace App\Http\Controllers;

use App\Exports\MasterItemsExcelExport;
use App\Http\Requests\MasterItem\MasterItemRequest;
use App\Models\Category;
use App\Models\MasterItem;
use App\Services\MasterItemService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class MasterItemsController extends Controller
{
    public function __construct(private readonly MasterItemService $service)
    {
    }

    public function index()
    {
        return view('master_items.index.index', [
            'categories' => Category::orderBy('nama')->get(['id', 'nama']),
        ]);
    }

    /**
     * Endpoint server-side DataTables (filter kode, nama, harga min/max, kategori).
     */
    public function search(Request $request): JsonResponse
    {
        return response()->json($this->service->datatable($request));
    }

    /**
     * Download seluruh Master Items (mengikuti filter aktif) sebagai Excel.
     */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        $fileName = 'master-items-' . now()->format('Ymd-His') . '.xlsx';
        $path = storage_path('app/tmp/' . $fileName);

        if (! is_dir(dirname($path))) {
            mkdir(dirname($path), 0775, true);
        }

        (new MasterItemsExcelExport($this->service->exportQuery($request)))->store($path);

        return response()->download($path, $fileName)->deleteFileAfterSend();
    }

    public function formView(string $method, int $id = 0)
    {
        $item = $method === 'new' ? null : $this->service->findById($id);
        abort_if($method !== 'new' && ! $item, 404);

        return view('master_items.form.index', [
            'method'             => $method,
            'item'               => $item,
            'categories'         => Category::orderBy('nama')->get(['id', 'nama']),
            'selectedCategories' => $item ? $item->categories->pluck('id')->all() : [],
        ]);
    }

    public function formSubmit(MasterItemRequest $request, string $method, int $id = 0)
    {
        $data = $request->validated();
        $foto = $request->file('foto');

        if ($method === 'new') {
            $this->service->store($data, $foto);
            $message = 'Master item berhasil ditambahkan.';
        } else {
            $this->service->update($id, $data, $foto);
            $message = 'Master item berhasil diperbarui.';
        }

        return redirect('master-items')->with('success', $message);
    }

    public function singleView(string $kode)
    {
        $data = $this->service->findByKode($kode);
        abort_if(! $data, 404);

        return view('master_items.single.index', ['data' => $data]);
    }

    public function delete(int $id)
    {
        // Soft delete -> data tetap ada di database (keamanan/audit).
        $this->service->delete($id);

        return redirect('master-items')->with('success', 'Master item berhasil dihapus.');
    }

    /**
     * Utility dev: mengisi data acak (dipertahankan dari versi awal).
     */
    public function updateRandomData(): JsonResponse
    {
        $data = MasterItem::get();
        foreach ($data as $item) {
            $item->harga_beli = rand(100, 1000000);
            $item->laba = rand(10, 99);
            $item->kode = str_pad((string) $item->id, 5, '0', STR_PAD_LEFT);
            $item->supplier = $this->getRandomSupplier();
            $item->jenis = $this->getRandomJenis();
            $item->save();
        }

        return response()->json(['status' => 200, 'data' => $data]);
    }

    private function getRandomSupplier(): string
    {
        $array = ['Tokopaedi', 'Bukulapuk', 'TokoBagas', 'E Commurz', 'Blublu'];

        return $array[rand(0, 4)];
    }

    private function getRandomJenis(): string
    {
        $array = ['Obat', 'Alkes', 'Matkes', 'Umum', 'ATK'];

        return $array[rand(0, 4)];
    }
}
