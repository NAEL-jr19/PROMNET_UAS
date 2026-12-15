@extends('layout.user')

@section('title', 'Katalog Produk - Adventure Shop')

@section('content')
	<!-- START SECTION TOP -->
	<section class="section-top">
		<div class="container">
			<div class="col-lg-10 offset-lg-1 text-center">
				<div class="section-top-title wow fadeInRight" data-wow-duration="1s" data-wow-delay="0.3s"
					data-wow-offset="0">
					<h1>Katalog Produk</h1>
					<ul>
						<li> Temukan berbagai perlengkapan petualangan dan olahraga terbaik untuk menemani setiap aktivitas
							outdoor Anda. Kualitas teruji, nyaman dipakai, dan siap diajak menjelajah. </li>
					</ul>
				</div>
			</div>
		</div>
	</section>
	<!-- END SECTION TOP -->

	<!-- START KATALOG PRODUK  -->
	<section class="section-padding katalog-produk">
		<div class="container">
			<div class="row">
				@forelse ($produk as $item)
					<div class="col-lg-4 col-sm-6 col-xs-12">

						<div class="single_course">
							<div class="single_c_img">
								@if ($item->foto)
									<img src="{{ asset('storage/foto_produk/' . $item->foto) }}" class="img-fluid"
										alt="{{ $item->nama_produk }}">
								@else
									<div class="d-flex align-items-center justify-content-center bg-light text-muted"
										style="height: 200px;" >
										Tidak ada foto
									</div>
								@endif

								<span>{{ $item->kategori->nama_kategori ?? 'Tanpa Kategori' }}</span>
							</div>

							<h4>
								<a href="#">{{ $item->nama_produk }}</a>
							</h4>

							<p>Merk: {{ $item->merek ?? '-' }}</p>
							<p> Rp{{ number_format($item->harga, 0, ',', '.') }}</p>
							<hr>

							<div>
								<p>{{ $item->deskripsi ?? 'Belum ada deskripsi produk.' }}</p>
							</div>

							@if ($item->stok > 0)
								<div class="price">Stok: {{ $item->stok }}</div>
							@else
								<div class="price text-danger">Stok Habis</div>
							@endif
						</div>
					</div>

					<!-- END COL -->
				@empty
					<div class="col-12 text-center">
						<p>Belum ada produk pada katalog.</p>
					</div>
				@endforelse
			</div><!--- END ROW -->
		</div><!--- END CONTAINER -->
	</section>
	<!-- END KATALOG PRODUK -->
@endsection