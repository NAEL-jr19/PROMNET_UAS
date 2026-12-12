@extends('layout.admin')
 
@section('title', 'Ubah Produk')
@section('subtitle', 'Perbarui data produk yang dipilih')
 
@section('content')
  <div class="text-start">
    <form action="{{ route('admin.produk.update', $produk) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
 
      @include('admin.produk._form')
 
      <div class="d-flex gap-2">
        <button type="submit" class="btn-custom btn-custom-primary">
          <i class="bi bi-check-lg"></i> Simpan Perubahan
        </button>
        <a href="{{ route('admin.produk.index') }}" class="btn-custom btn-custom-secondary">
          Batal
        </a>
      </div>
    </form>
  </div>
@endsection