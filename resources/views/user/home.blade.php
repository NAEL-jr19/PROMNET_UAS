@extends('layout.user')

@push('scripts')
    <script src="{{ asset('assetsUser/js/advntr.js') }}"></script>


    @if (session('success'))
        <script>
            const modalElement = document.getElementById('pesananBerhasilModal');

            if (modalElement) {
                bootstrap.Modal.getOrCreateInstance(modalElement).show();
            }
        </script>
    @endif



@endpush

@section('title', 'Home - Adventure Shop')

@section('content')


    <div class="modal fade" id="pesananBerhasilModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">

                <div class="modal-body text-center">
                    <h4>✓</h4>
                    <p class="fw-bold" style="font-size: 20px;">{{ session('success') }}</p>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-success" data-bs-dismiss="modal" style="font-size: 20px;">
                        OK
                    </button>
                </div>
            </div>
        </div>
    </div>



    {{-- HERO SECTION --}}
    <section class="py-5" style="background-color: #edf2ed;">
        <div class="container py-4">
            <div class="row align-items-center g-4">
                <div class="col-lg-6">
                    <span class="badge bg-primary mb-3">
                        EXPLORE YOUR ADVENTURE
                    </span>

                    <h1 class="display-4 fw-bold mb-3">
                        Temukan Perlengkapan Petualanganmu
                    </h1>

                    <p class="text-secondary mb-4">
                        Lengkapi kebutuhan petualanganmu dengan perlengkapan
                        berkualitas untuk setiap perjalanan.
                    </p>

                    <form action="{{ route('user.katalog-produk') }}" method="GET" class="d-flex gap-2 mb-4">
                        <input type="text" name="search" class="form-control"
                            placeholder="Cari perlengkapan petualangan...">

                        <button type="submit" class="btn btn-primary px-4">
                            Cari
                        </button>
                    </form>

                    <a href="{{ route('user.katalog-produk') }}" class="btn btn-primary btn-lg">
                        Jelajahi Produk
                    </a>
                </div>

                <div class="col-lg-6">
                    <img src="{{ asset('assetsUser/img/bg/advntr-home.jpg') }}" class="img-fluid rounded-4 shadow"
                        alt="Adventure Shop" style="width: 100%; height: 350px; object-fit: cover;">
                </div>
            </div>
        </div>
    </section>


    {{-- CATEGORY SECTION --}}
    <section class="food_section layout_padding-bottom">
        <div class="container">

            <div class="heading_container heading_center">
                <h2>Our Gear</h2>
            </div>

            {{-- KATEGORI --}}
            <ul class="filters_menu" id="kategoriFilter">
                <li class="active">
                    <a href="#" data-filter="all">All</a>
                </li>

                @foreach ($kategori as $item)
                    <li>
                        <a href="#" data-filter="{{ $item->id }}">
                            {{ $item->nama_kategori }}
                        </a>
                    </li>
                @endforeach
            </ul>

            {{-- PRODUK --}}
            <div class="filters-content">
                <div class="row grid" id="daftarProduk">

                    @forelse ($produk as $item)
                        <div class="col-sm-6 col-lg-4 all produk-item" data-kategori-id="{{ $item->kategori_id }}">

                            <div class="box">
                                <div>
                                    <div class="img-box">
                                        @if ($item->foto)
                                            <img src="{{ asset('storage/foto_produk/' . $item->foto) }}"
                                                alt="{{ $item->nama_produk }}">
                                        @else
                                            <div class="d-flex align-items-center justify-content-center bg-light text-muted"
                                                style="height: 200px;">
                                                Tidak ada foto
                                            </div>
                                        @endif
                                    </div>

                                    <div class="detail-box">
                                        <h5>{{ $item->nama_produk }}</h5>

                                        <p>
                                            {{ $item->deskripsi ?? 'Perlengkapan petualangan pilihan.' }}
                                        </p>

                                        <div class="options">
                                            <h6>
                                                Rp {{ number_format($item->harga, 0, ',', '.') }}
                                            </h6>

                                            <a href="{{ route('user.produk-detail', $item->id) }}">
                                                <i class="fa fa-shopping-cart"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center">
                            <p>Belum ada produk tersedia.</p>
                        </div>
                    @endforelse

                </div>
            </div>

        </div>
    </section>

    {{-- LATEST PRODUCTS --}}
    <section class="py-5 bg-light">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold mb-1">Produk Terbaru</h2>
                    <p class="text-secondary mb-0">
                        Temukan perlengkapan terbaru dari kami.
                    </p>
                </div>

                <a href="{{ route('user.katalog-produk') }}" class="btn btn-outline-primary">
                    Lihat Semua
                </a>
            </div>

            <div class="row g-4">
                @forelse ($produk as $item)
                    <div class="col-6 col-md-4 col-lg-3">
                        <div class="card border-0 shadow-sm h-100">

                            @if ($item->foto)
                                <img src="{{ asset('storage/foto_produk/' . $item->foto) }}" class="card-img-top"
                                    alt="{{ $item->nama_produk }}" style="height: 200px; object-fit: cover;">
                            @else
                                <div class="bg-white d-flex align-items-center justify-content-center" style="height: 200px;">
                                    <span class="text-secondary">Tidak ada foto</span>
                                </div>
                            @endif

                            <div class="card-body">
                                <small class="text-dark">
                                    {{ $item->kategori->nama_kategori ?? 'Umum' }}
                                </small>

                                <h5 class="card-title fw-semibold mt-2">
                                    {{ $item->nama_produk }}
                                </h5>

                                <p class="fw-bold text-primary mb-0">
                                    Rp {{ number_format($item->harga, 0, ',', '.') }}
                                </p>
                            </div>

                            <div class="card-footer bg-white border-0 pt-0">
                                <a href="{{ route('user.produk-detail', $item->id) }}" class="btn btn-outline-primary w-100">
                                    Lihat Produk
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-4">
                        <p class="text-secondary">
                            Belum ada produk tersedia.
                        </p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>


    {{-- PROMOTION SECTION --}}
    <section class="py-5">
        <div class="container">
            <div class="rounded-4 p-5 text-center text-white" style="background-color: #244b36;">
                <h2 class="fw-bold mb-3 text-white">
                    Siap Memulai Petualanganmu?
                </h2>

                <p class="mb-4">
                    Temukan berbagai perlengkapan yang mendukung setiap
                    perjalanan dan aktivitas luar ruanganmu.
                </p>

                <a href="{{ route('user.katalog-produk') }}" class="btn btn-success btn-lg">
                    Belanja Sekarang
                </a>
            </div>
        </div>
    </section>

@endsection