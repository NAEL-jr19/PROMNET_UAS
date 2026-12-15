@extends('layout.user')

@section('title', 'Detail Produk - Adventure Shop')

@section('content')
    <div class="container py-5">
        <div class="single_course">
            <div class="single_c_img">
                @if ($produk->foto)
                    <img src="{{ asset('storage/foto_produk/' . $produk->foto) }}" class="img-fluid"
                        style="width: 100%; max-width: 500px; height: auto; display: block; margin: auto;"
                        alt="{{ $produk->nama_produk }}">
                @else
                    <div class="bg-light text-muted text-center p-5">
                        Tidak ada foto
                    </div>
                @endif
            </div>
        </div>

        <div class="mt-4">
            <div class="d-flex justify-content-between align-items-center mt-4">
                <h2>{{ $produk->nama_produk }} </h2>

                <h2 class="mb-0 text-primary">
                    Rp {{ number_format($produk->harga, 0, ',', '.') }}
                </h2>
            </div>

            <div class="d-flex justify-content-between align-items-center">
                <p class="text fw-bold mb-2" style="font-size: 21px;">Merk: {{ $produk->merek ?? '-' }}</p>
                @if ($produk->stok > 0)
                    <p class="text fw-bold text-center mb-2">Stok: {{ $produk->stok }}</p>
                @endif
            </div>

            <p class="text fw-bold mb-2">{{ $produk->kategori->nama_kategori ?? 'Tanpa Kategori' }}</p>

            <hr>

            <p class="text" style="font-size: 19px;">{{ $produk->deskripsi }}</p>
        </div>

        <div style="display: grid; 
                    grid-template-columns: 1fr 1fr;
                    width: 100%;
                    margin-top: 30px;
                ">

            <form action="{{ route('user.cart.add', $produk->id) }}" method="POST">
                @csrf

                <input type="hidden" name="jumlah" value="1">

                <button type="submit" class="btn btn-primary px-5 py-3" style="font-size: 16px;" {{ $produk->stok <= 0 ? 'disabled' : '' }}>
                    <i class="fa fa-shopping-cart"></i>
                </button>
            </form>
            <form action="{{  route('user.checkout.langsung', $produk->id) }}" method="POST">
                @csrf
                    <button type="submit" class="btn btn-outline-primary px-5 py-3" style="font-size: 16px;" {{ $produk->stok <= 0 ? 'disabled' : '' }}>
                        Pesan Sekarang
                    </button>
            </form>

        </div>

@endsection