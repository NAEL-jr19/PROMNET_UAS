
$(document).ready(function () {
    $('#kategoriFilter a').on('click', function (e) {
        e.preventDefault();

        const filter = String($(this).attr('data-filter'));
        const $produk = $('.produk-item');

        // Ubah kategori aktif
        $('#kategoriFilter li').removeClass('active');
        $(this).closest('li').addClass('active');

        // Tentukan produk yang sesuai
        const $cocok = $produk.filter(function () {
            const kategoriId = String($(this).attr('data-kategori-id'));
            return filter === 'all' || kategoriId === filter;
        });

        // Beri efek blur pada semua produk
        $produk.removeClass('produk-muncul');
        $produk.addClass('produk-blur');

        setTimeout(function () {
            // Sembunyikan produk yang tidak sesuai
            $produk.hide();

            // Tampilkan produk yang sesuai
            $cocok.show();

            // Hilangkan blur secara bertahap
            requestAnimationFrame(function () {
                $cocok.removeClass('produk-blur');
                $cocok.addClass('produk-muncul');
            });

            // Pesan jika produk kosong
            if ($cocok.length === 0) {
                $('#produkKosong').show();
            } else {
                $('#produkKosong').hide();
            }
        }, 300);
    });
});
