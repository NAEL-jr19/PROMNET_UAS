@extends('layout.user')

@section('content')

    <!-- Page Header Start -->
    <div class="container-fluid mt-5 mb-4">
        <div class="d-flex flex-column align-items-center justify-content-center" style="min-height: 100px">
            <h1 class="fw-bold text-uppercase mb-3"> KERANJANG ADVENTURE</h1>
        </div>
    </div>
    <!-- Page Header End -->


    <!-- Cart Start -->
    <div class="container-fluid pt-5">
        <div class="row px-xl-5">
            <div class="col-lg-8 table-responsive mb-5">
                <table class="table table-bordered text-center mb-0">
                    <thead class="bg-secondary text-dark">
                        <tr>
                            <th>Products</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Total</th>
                            <th>Remove</th>
                        </tr>
                    </thead>
                    @php
                        $keranjang = session('keranjang', []);
                        $subtotal = 0;

                        foreach ($keranjang as $item) {
                            $subtotal += $item['harga'] * $item['jumlah'];
                        }
                    @endphp

                    <tbody class="align-middle" id="cart-items">
                        @forelse ($keranjang as $id => $item)
                            @php
                                $totalProduk = $item['harga'] * $item['jumlah'];
                            @endphp

                            <tr data-id="{{ $id }}">
                                <td class="align-middle">
                                    @if (!empty($item['foto']))
                                        <img src="{{ asset('storage/foto_produk/' . $item['foto']) }}"
                                            style="width: 70px; height: 70px; object-fit: cover;">
                                    @endif
                                    {{ $item['nama_produk'] }}
                                </td>

                                <td class="align-middle">
                                    Rp {{ number_format($item['harga'], 0, ',', '.') }}
                                </td>

                                <td class="align-middle">
                                    <div class="input-group quantity mx-auto" style="width: 130px;">

                                        <button type="button" class="btn btn-sm btn-outline-primary btn-quantity"
                                            data-url="{{ route('user.cart.kurang', $id) }}">
                                            <i class="fa fa-minus"></i>
                                        </button>

                                        <input type="text" class="form-control form-control-sm text-center quantity-value"
                                            value="{{ $item['jumlah'] }}" readonly>

                                        <button type="button" class="btn btn-sm btn-outline-primary btn-quantity"
                                            data-url="{{ route('user.cart.tambah', $id) }}">
                                            <i class="fa fa-plus"></i>
                                        </button>

                                    </div>
                                </td>

                                <td class="align-middle row-total">
                                    Rp {{ number_format($totalProduk, 0, ',', '.') }}
                                </td>

                                <td class="align-middle">
                                    <button type="button" class="btn btn-sm btn-outline-danger btn-remove"
                                        data-url="{{ route('user.cart.hapus', $id) }}">
                                        <i class="fa fa-times"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    Keranjang masih kosong.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="col-lg-4">
                <div class="card border-secondary mb-5">
                    <div class="card-header" style="background-color: #040e397c;">
                        <h4 class="fw-bold m-0">Keranjang</h4>
                    </div>

                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-3">
                            <h6 class="fw-bold" style="color: #212529;">Subtotal</h6>

                            <h6 class="fw-bold" id="cart-subtotal" style="color: #212529;">
                                Rp {{ number_format($subtotal, 0, ',', '.') }}
                            </h6>
                        </div>
                    </div>

                    <div class="card-footer border-secondary bg-transparent">
                        <div class="d-flex justify-content-between">
                            <h5 class="fw-bold" style="color: #212529;">Total</h5>

                            <h5 class="fw-bold" id="cart-total" style="color: #212529;">
                                Rp {{ number_format($subtotal, 0, ',', '.') }}
                            </h5>
                        </div>
                        <div class="d-flex justify-content-end mt-5">
                            <a href="{{ route('user.cart.checkout') }}" class="fw-bold btn btn-block btn-primary py-3 mt-3"
                                style="background-color: #040e39;">
                                Lanjutkan Pembayaran
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Cart End -->

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {

                document.querySelectorAll('.btn-quantity').forEach(function (button) {

                    button.addEventListener('click', function () {

                        const tombol = this;
                        const baris = tombol.closest('tr');

                        tombol.disabled = true;

                        fetch(tombol.dataset.url, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept': 'application/json'
                            }
                        })
                            .then(response => response.json().then(data => {
                                if (!response.ok) throw new Error(data.message);
                                return data;
                            }))
                            .then(data => {

                                if (data.jumlah === 0) {
                                    baris.remove();
                                } else {
                                    baris.querySelector('.quantity-value').value = data.jumlah;

                                    baris.querySelector('.row-total').textContent =
                                        'Rp ' + new Intl.NumberFormat('id-ID').format(data.totalProduk);
                                }

                                document.getElementById('cart-subtotal').textContent =
                                    'Rp ' + new Intl.NumberFormat('id-ID').format(data.subtotal);

                                document.getElementById('cart-total').textContent =
                                    'Rp ' + new Intl.NumberFormat('id-ID').format(data.subtotal);

                                if (data.subtotal === 0) {
                                    document.getElementById('cart-items').innerHTML = `
                                                    <tr>
                                                        <td colspan="5" class="text-center py-5">
                                                            Keranjang masih kosong.
                                                        </td>
                                                    </tr>
                                                `;
                                }

                            })
                            .catch(error =>
                                alert(error.message))
                            .finally(() => {
                                tombol.disabled = false;
                            });

                    });

                });


                document.querySelectorAll('.btn-remove').forEach(function (button) {

                    button.addEventListener('click', function () {

                        const tombol = this;
                        const baris = tombol.closest('tr');

                        tombol.disabled = true;

                        fetch(tombol.dataset.url, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept': 'application/json'
                            }
                        })
                            .then(response => response.json().then(data => {
                                if (!response.ok) throw new Error(data.message);
                                return data;
                            }))
                            .then(data => {

                                baris.remove();

                                document.getElementById('cart-subtotal').textContent =
                                    'Rp ' + new Intl.NumberFormat('id-ID').format(data.subtotal);

                                document.getElementById('cart-total').textContent =
                                    'Rp ' + new Intl.NumberFormat('id-ID').format(data.subtotal);

                                if (data.subtotal === 0) {
                                    document.getElementById('cart-items').innerHTML = `
                                        <tr>
                                            <td colspan="5" class="text-center py-5">
                                                Keranjang masih kosong.
                                            </td>
                                        </tr>
                                    `;
                                }

                            })
                            .catch(error => alert(error.message))
                            .finally(() => {
                                tombol.disabled = false;
                            });
                    });

                });

            });
        </script>
    @endpush
@endsection