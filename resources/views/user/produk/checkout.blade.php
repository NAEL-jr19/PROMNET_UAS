@extends('layout.user')

@section('content')

    <!-- Checkout Start -->
    <form action="{{ route('user.checkout.proses') }}" method="POST">
        @csrf

        <div class="container pt-5">
            <div class="row justify-content-center mb-4 px-xl-5">
                <div class="col-lg-8">
                    <div class="mb-4">
                        <h4 class="font-weight-semi-bold mb-4">
                            Informasi Penerima
                        </h4>
                        <div class="row">

                            <div class="col-md-12 form-group">
                                <label>Nama Lengkap</label>
                                <input class="form-control" type="text" name="nama_penerima">
                            </div>

                            <div class="col-md-12 form-group">
                                <label>Alamat Email</label>
                                <input class="form-control" type="email" name="email">
                            </div>

                            <div class="col-md-12 form-group">
                                <label>No. WhatsApp</label>
                                <input class="form-control" type="text" name="no_wa">
                            </div>

                            <div class="col-md-12 form-group">
                                <label>Alamat Lengkap</label>
                                <textarea class="form-control" name="alamat" rows="3"
                                    placeholder="Masukkan alamat lengkap"></textarea>
                            </div>

                            <div class="col-md-12 form-group">
                                <label>Detail Alamat (Opsional)</label>
                                <input class="form-control" type="text" name="detail_alamat"
                                    placeholder="Patokan rumah, nomor rumah, dsb.">
                            </div>

                            <div class="col-md-12 form-group">
                                <label>Provinsi</label>
                                <input class="form-control" type="text" name="provinsi">
                            </div>

                            <div class="col-md-12 form-group">
                                <label>Kota/Kabupaten</label>
                                <input class="form-control" type="text" name="kota">
                            </div>

                            <div class="col-md-12 form-group">
                                <label>Kode Pos</label>
                                <input class="form-control" type="text" name="kode_pos">
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>

        </div>
        <div class="col-lg-4 mx-auto">
            <div class="card border-secondary">
                <div class="card-header bg-secondary border-0">
                    <h4 class="fw-bold py-3">Daftar Produk</h4>
                </div>
                <div class="card-body">

                    @foreach ($keranjang as $item)
                        <div class="d-flex justify-content-between">
                            <p>{{ $item['nama_produk'] }} ({{ $item['jumlah'] }}x)</p>
                            <p>Rp {{ number_format($item['harga'] * $item['jumlah'], 0, ',', '.') }}</p>
                        </div>
                        <br>
                    @endforeach

                    <hr>
                    <div class="d-flex justify-content-between mb-3 pt-1">
                        <p class="fw-bold">Subtotal</p>
                        <h6 class="fw-bold" id="cart-subtotal" style="color: #212529;">
                            Rp {{ number_format($subtotal, 0, ',', '.') }}
                        </h6>
                    </div>
                    <div class="d-flex justify-content-between mb-3 pt-1">
                        <p class="fw-medium">Ongkos Kirim</p>
                        <h6 class="fw-medium" id="cart-ongkir" style="color: #212529;">
                            Rp {{ number_format($ongkir, 0, ',', '.') }}
                        </h6>
                    </div>
                </div>
                <div class="card-footer border-secondary bg-transparent">
                    <div class="d-flex justify-content-between mt-2">
                        <p class="fw-bold">TOTAL</p>
                        <h5 class="fw-bold" id="cart-total" style="color: #212529;">
                            Rp {{ number_format($subtotal + $ongkir, 0, ',', '.') }}
                        </h5>
                    </div>
                </div>
            </div>
            <div class="card border-secondary mt-5 mb-5">
                <div class="card-header bg-secondary border-0">
                    <h4 class="fw-bold py-3">Payment</h4>
                </div>
                <div class="card-body">
                    <div class="">
                        <div class="custom-control custom-radio">
                            <input type="radio" class="custom-control-input" name="metode_pembayaran" id="banktransfer"
                                value="Transfer Bank" required>
                            <label class="custom-control-label" for="banktransfer">Bank Transfer</label>
                        </div>
                    </div>
                </div>
                <div class="card-footer border-secondary bg-transparent">
                    <button type="submit" class="btn btn-lg btn-block btn-primary font-weight-bold my-3 py-3">Place
                        Order</button>
                </div>
            </div>
        </div>
    </form>

    <!-- Checkout End -->


@endsection