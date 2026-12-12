@extends('layout.admin')

@section('title', 'Data Produk')
@section('subtitle', 'Data-data produk perlengkapan adventure yang tersedia di toko')

@section('content')
  @include('admin._alert')

  <div class="d-flex justify-content-end mb-3">
    <a href="{{ route('admin.produk.create') }}" class="btn-custom btn-custom-primary">
      <i class="bi bi-plus-lg"></i> Tambah Produk
    </a>
  </div>

  <div class="table-card-custom">
    <div class="table-responsive">
      <table class="table-custom">
        <thead>
          <tr>
            <th>No</th>
            <th>Foto</th>
            <th>Nama Produk</th>
            <th>Deskripsi Produk</th>
            <th>Merek</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Status</th>
            <th class="text-center">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($produk as $item)
            <tr>
              <td>{{ $loop->iteration }}</td>

              <td>
                @if ($item->foto)
                  <img src="{{ asset('storage/foto_produk/' . $item->foto) }}" alt="Foto {{ $item->nama_produk }}"
                    class="img-thumbnail" style="max-width: 100px;">
                @else
                  Tidak ada foto
                @endif
              </td>

              <td class="table-product-name">{{ $item->nama_produk }}</td>

              <td class="table-description">{{ $item->deskripsi ?? 'Belum ada deskripsi produk.' }}</td>

              <td>{{ $item->merek ?? '-' }}</td>

              <td>{{ $item->kategori->nama_kategori }}</td>

              <td> Rp{{ number_format($item->harga, 0, ',', '.') }}</td>

              <td>{{ $item->stok }}</td>

              <td>
                @if ($item->stok > 0)
                  <span class="badge-table success">Tersedia</span>
                @else
                  <span class="badge-table failed">Habis</span>
                @endif
              </td>

              <td>
                <div class="d-flex justify-content-center gap-2">
                  <a href="{{ route('admin.produk.show', $item) }}" class="btn-custom btn-custom-primary btn-custom-sm">
                    <i class="bi bi-eye"></i> Detail
                  </a>

                  <a href="{{ route('admin.produk.edit', $item) }}" class="btn-custom btn-custom-warning btn-custom-sm">
                    <i class="bi bi-pencil"></i> Edit
                  </a>

                  <form action="{{ route('admin.produk.destroy', $item) }}" method="POST"
                    onsubmit="return confirm('Hapus produk ini?')">
                    @csrf
                    @method('DELETE')
                    
                    <button type="submit" class="btn-custom btn-custom-danger btn-custom-sm">
                      <i class="bi bi-trash"></i> Hapus
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="8" class="text-center">Belum ada data produk.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection