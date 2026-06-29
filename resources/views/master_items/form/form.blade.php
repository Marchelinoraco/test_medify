<form method="POST" action="{{ url('master-items/form/' . $method . '/' . ($item->id ?? '')) }}" enctype="multipart/form-data">
    @csrf
    @if($method == 'edit')
    <div class="form-group">
        <label>Kode Barang</label>
        <input type="text" class="form-control" name="kode_barang" required readonly value="{{$item->kode ?? ''}}">
    </div>
    @endif

    <div class="form-group">
        <label>Nama</label>
        <input type="text" class="form-control" name="nama" required value="{{ old('nama', $item->nama ?? '') }}">
    </div>

    <div class="form-group">
        <label>Foto</label>
        @if(!empty($item) && $item->foto_url)
            <div class="mb-2">
                <img src="{{ $item->foto_url }}" alt="Foto {{ $item->nama }}" style="max-height: 120px;" class="img-thumbnail">
            </div>
        @endif
        <input type="file" class="form-control" name="foto" accept="image/*">
        <small class="text-muted">Format: jpeg, jpg, png, webp. Maksimal 2MB.</small>
    </div>

    <div class="form-group">
        <label>Harga Beli</label>
        <input type="number" class="form-control" name="harga_beli" required value="{{ old('harga_beli', $item->harga_beli ?? '') }}">
    </div>

    <div class="form-group">
        <label>Laba (dalam persen)</label>
        <input type="number" class="form-control" name="laba" required value="{{ old('laba', $item->laba ?? '') }}">
    </div>

    @php $selected = old('supplier', $item->supplier ?? ''); @endphp
    <div class="form-group">
        <label>Supplier</label>
        <select class="form-control" required name="supplier">
            <option @if($selected == '') selected @endif value="">--Pilih--</option>
            @foreach(['Tokopaedi','Bukulapuk','TokoBagas','E Commurz','Blublu'] as $supplier)
                <option @if($selected == $supplier) selected @endif>{{ $supplier }}</option>
            @endforeach
        </select>
    </div>

    @php $selectedJenis = old('jenis', $item->jenis ?? ''); @endphp
    <div class="form-group">
        <label>Jenis</label>
        <select class="form-control" required name="jenis">
            <option @if($selectedJenis == '') selected @endif value="">--Pilih--</option>
            @foreach(['Obat','Alkes','Matkes','Umum','ATK'] as $jenis)
                <option @if($selectedJenis == $jenis) selected @endif>{{ $jenis }}</option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label>Kategori</label>
        @php $selectedCats = collect(old('categories', $selectedCategories ?? [])); @endphp
        <select class="form-control" name="categories[]" multiple size="5">
            @foreach($categories as $category)
                <option value="{{ $category->id }}" @if($selectedCats->contains($category->id)) selected @endif>
                    {{ $category->nama }}
                </option>
            @endforeach
        </select>
        <small class="text-muted">Tahan Ctrl (Windows) / Cmd (Mac) untuk memilih lebih dari satu.</small>
    </div>

    <button class="btn btn-primary mt-3">Submit</button>
</form>
