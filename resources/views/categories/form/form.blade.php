<form method="POST" action="{{ url('categories/form/' . $method . '/' . ($category->id ?? '')) }}">
    @csrf

    <div class="form-group">
        <label>Nama Kategori</label>
        <input type="text" class="form-control" name="nama" required
               value="{{ old('nama', $category->nama ?? '') }}">
    </div>

    <div class="form-group">
        <label>Kode Kategori</label>
        <input type="text" class="form-control" name="kode" required
               value="{{ old('kode', $category->kode ?? '') }}">
    </div>

    <button class="btn btn-primary mt-3">Submit</button>
</form>
