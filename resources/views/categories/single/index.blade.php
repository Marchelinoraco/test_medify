@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="form-group mb-2">
                <a href="{{url('categories')}}" class="btn btn-secondary">Kembali ke Daftar Kategori</a>
                <a class="btn btn-danger" href="{{url('categories/view')}}/{{$category->id}}/pdf">Download PDF</a>
            </div>
            <div class="card">
                <div class="card-header">Detail Kategori</div>

                <div class="card-body">
                    <table class="mb-4">
                        <tr>
                            <th>Nama</th>
                            <td>:</td>
                            <td>{{ $category->nama }}</td>
                        </tr>
                        <tr>
                            <th>Kode</th>
                            <td>:</td>
                            <td>{{ $category->kode }}</td>
                        </tr>
                    </table>

                    <h5>Daftar Item pada Kategori Ini</h5>
                    <table class="table table-striped" style="width:100%">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Nama</th>
                                <th>Jenis</th>
                                <th>Harga Beli</th>
                                <th>Harga Jual</th>
                                <th>Supplier</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($category->masterItems as $item)
                                <tr>
                                    <td>{{ $item->kode }}</td>
                                    <td>{{ $item->nama }}</td>
                                    <td>{{ $item->jenis }}</td>
                                    <td>{{ number_format($item->harga_beli, 0, ',', '.') }}</td>
                                    <td>{{ number_format($item->harga_jual, 0, ',', '.') }}</td>
                                    <td>{{ $item->supplier }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">Belum ada item pada kategori ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="mt-3">
                        <a class="btn btn-info" href="{{url('categories/form/edit')}}/{{$category->id}}">Edit</a>
                        <a class="btn btn-danger" href="{{url('categories/delete')}}/{{$category->id}}"
                           onclick="return confirm('Yakin ingin menghapus kategori ini?');">Delete</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('js')
@endsection
