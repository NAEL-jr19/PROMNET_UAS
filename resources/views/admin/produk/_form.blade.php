<div class="row g-3 mb-4">
    <div class="col-md-6">
        <label for="nama_produk" class="form-label">Nama Produk</label>
        <input type="text" id="nama_produk" name="nama_produk" value="{{ old('nama_produk', $produk->nama_produk) }}"
            class="form-control @error('nama_produk') is-invalid @enderror">
        @error('nama_produk')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="kategori_id" class="form-label">Kategori</label>
        <select id="kategori_id" name="kategori_id" class="form-select @error('kategori_id') is-invalid @enderror">
            <option value="">-- Pilih kategori --</option>
            @foreach ($kategori as $item)
                <option value="{{ $item->id }}" @selected(old('kategori_id', $produk->kategori_id) == $item->id)>
                    {{ $item->nama_kategori }}
                </option>
            @endforeach
        </select>
        @error('kategori_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="merek" class="form-label">Merek</label>
        <input type="text" id="merek" name="merek" value="{{ old('merek', $produk->merek) }}"
            class="form-control @error('merek') is-invalid @enderror">
        @error('merek')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-12">
        <label for="deskripsi" class="form-label">Deskripsi Produk</label>
        <textarea id="deskripsi" name="deskripsi" rows="4"
            class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $produk->deskripsi) }}</textarea>
        @error('deskripsi')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="harga" class="form-label">Harga</label>
        <input type="number" id="harga" name="harga" min="0" value="{{ old('harga', $produk->harga) }}"
            class="form-control @error('harga') is-invalid @enderror">
        @error('harga')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="stok" class="form-label">Stok</label>
        <input type="number" id="stok" name="stok" min="0" value="{{ old('stok', $produk->stok) }}"
            class="form-control @error('stok') is-invalid @enderror">
        @error('stok')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="foto" class="form-label">Foto Produk</label>
        <input type="file" id="foto" name="foto" accept="image/*"
            class="form-control @error('foto') is-invalid @enderror">
        @if ($produk->foto)
            <div class="mt-2">
                <img src="{{ asset('storage/foto_produk/' . $produk->foto) }}" alt="Foto {{ $produk->nama_produk }}"
                    class="img-thumbnail" style="max-width: 100px;">
            </div>
        @endif
        @error('foto')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>