<div class="row g-3 mb-4">
    <div class="col-md-12">
        <label for="nama_kategori" class="form-label">
            Nama Kategori
        </label>

        <input type="text" id="nama_kategori" name="nama_kategori"
            value="{{ old('nama_kategori', $kategori->nama_kategori ?? '') }}"
            class="form-control @error('nama_kategori') is-invalid @enderror">
        
        @error('nama_kategori')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-12">
        <label for="foto_kategori" class="form-label">
            Foto Kategori
        </label>

        <input type="file" id="foto_kategori" name="foto_kategori"
            accept="image/*"
            class="form-control @error('foto_kategori') is-invalid @enderror">

        @error('foto_kategori')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

         @if (!empty($kategori->foto_kategori))
            <div class="mt-2">
                <small class="text-muted d-block mb-1">Foto saat ini:</small>
                <img src="{{ asset('storage/foto_kategori/' . $kategori->foto_kategori) }}"
                    alt="{{ $kategori->nama_kategori }}"
                    class="img-thumbnail"
                    style="max-height: 150px;">
            </div>
        @endif
    </div>
</div>