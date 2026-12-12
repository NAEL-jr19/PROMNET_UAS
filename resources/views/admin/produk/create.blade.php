@extends('layout.admin')
 
@section('title', 'Tambah Produk')
@section('subtitle', 'Isi formulir berikut untuk menambah produk baru')
 
@section('content')
  <div class="text-start">
    <form action="{{ route('admin.produk.store') }}" method="POST" enctype="multipart/form-data">
      @csrf
 
      @include('admin.produk._form')
 
      <div class="d-flex gap-2">
        <button type="submit" class="btn-custom btn-custom-primary">
          <i class="bi bi-check-lg"></i> Simpan
        </button>
        <a href="{{ route('admin.produk.index') }}" class="btn-custom btn-custom-secondary">
          Batal
        </a>
      </div>
    </form>
  </div>
@endsection