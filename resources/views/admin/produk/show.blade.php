@extends('layout.admin')

@section('title', 'Detail Produk')
@section('subtitle', 'Informasi lengkap satu produk')

@section('content')
  <div class="text-start">
    <h4 class="mb-3">{{ $produk->nama_produk }}</h4>

    <table class="table table-borderless" style="max-width: 560px;">
      <tr>
        <th style="width: 160px;">Merek</th>
        <td>{{ $produk->merek ?? '-' }}</td>
      </tr>
      <tr>
        <th>Kategori</th>
        <td>{{ $produk->kategori->nama_kategori }}</td>
      </tr>
      <tr>
        <th>Deskripsi Produk</th>
        <td>{{ $produk->deskripsi ?? '-' }}</td>
      </tr>
      <tr>
        <th>Harga</th>
        <td>Rp{{ number_format($produk->harga, 0, ',', '.') }}</td>
      </tr>
      <tr>
        <th>Stok</th>
        <td>{{ $produk->stok }}</td>
      </tr>
      <tr>
        <th>Foto Produk</th>
        <td>
          @if ($produk->foto)
            <img src="{{ asset('storage/foto_produk/' . $produk->foto) }}" alt="Foto {{ $produk->nama_produk }}"
              class="img-thumbnail" style="max-width: 100px;">
          @else
            <span class="text-muted">Tidak ada foto</span>
          @endif
        </td>
      </tr>
      <tr>
        <th>Status</th>
        <td>
          @if ($produk->stok > 0)
            <span class="badge-table success">Tersedia</span>
          @else
            <span class="badge-table failed">Habis</span>
          @endif
        </td>
      </tr>
    </table>

    <div class="d-flex gap-2">
      <a href="{{ route('admin.produk.edit', $produk) }}" class="btn-custom btn-custom-warning">
        <i class="bi bi-pencil"></i> Edit
      </a>
      <a href="{{ route('admin.produk.index') }}" class="btn-custom btn-custom-secondary">
        Kembali
      </a>
    </div>
  </div>
@endsection