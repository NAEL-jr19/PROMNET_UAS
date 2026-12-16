<?php

namespace App\Http\Controllers;

use App\Models\DetailPesanan;
use App\Models\Kategori;
use App\Models\Pesanan;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function beranda()
    {
        $kategori = Kategori::with('produk')->get();
        $produk = Produk::with('kategori')->latest()->take(8)->get();

        return view('user.home', compact('kategori', 'produk'));
    }

    public function detailProduk(Produk $produk)
    {
        return view('user.produk.detail', compact('produk'));
    }

    public function tambahKeranjang(Request $request, Produk $produk)
    {
        if ($produk->stok <= 0) {
            return back()->with('error', 'Stok produk habis.');
        }

        $jumlah = (int) $request->input('jumlah', 1);

        if ($jumlah < 1 || $jumlah > $produk->stok) {
            return back()->with('error', 'Jumlah produk tidak valid.');
        }

        $keranjang = session()->get('keranjang', []);
        $id = $produk->id;

        $jumlahBaru = ($keranjang[$id]['jumlah'] ?? 0) + $jumlah;

        if ($jumlahBaru > $produk->stok) {
            return back()->with('error', 'Jumlah melebihi stok yang tersedia.');
        }

        $keranjang[$id] = [
            'produk_id' => $produk->id,
            'nama_produk' => $produk->nama_produk,
            'harga' => $produk->harga,
            'foto' => $produk->foto,
            'jumlah' => $jumlahBaru,
        ];

        session()->put('keranjang', $keranjang);

        return redirect()->route('user.cart')
            ->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    public function tambahJumlah($id)
    {
        $keranjang = session()->get('keranjang', []);
        $produk = Produk::findOrFail($id);

        if (!isset($keranjang[$id])) {
            return response()->json(['message' => 'Produk tidak ditemukan.'], 404);
        }

        if ($keranjang[$id]['jumlah'] >= $produk->stok) {
            return response()->json(['message' => 'Stok tidak mencukupi.'], 422);
        }

        $keranjang[$id]['jumlah']++;

        return $this->updateKeranjangResponse($keranjang, $id);
    }

    public function kurangJumlah($id)
    {
        $keranjang = session()->get('keranjang', []);

        if (!isset($keranjang[$id])) {
            return response()->json(['message' => 'Produk tidak ditemukan.'], 404);
        }

        $keranjang[$id]['jumlah']--;

        if ($keranjang[$id]['jumlah'] <= 0) {
            unset($keranjang[$id]);
        }

        return $this->updateKeranjangResponse($keranjang, $id);
    }

    public function hapusKeranjang($id)
    {
        $keranjang = session()->get('keranjang', []);

        if (!isset($keranjang[$id])) {
            return response()->json([
                'message' => 'Produk tidak ditemukan.'
            ], 404);
        }

        unset($keranjang[$id]);

        return $this->updateKeranjangResponse($keranjang, $id);
    }

    public function checkout()
    {
        $keranjang = session()->get('keranjang', []);

        if (empty($keranjang)) {
            return redirect()->route('user.cart.checkout')->with('error', 'Keranjang belanja masih kosong.');
        }

        $subtotal = 0;

        foreach ($keranjang as $item) {
            $subtotal += $item['harga'] * $item['jumlah'];
        }

        $ongkir = 19000;

        $total = $subtotal + $ongkir;
        return view('user.produk.checkout', compact('keranjang', 'subtotal', 'ongkir', 'total'));
    }

    public function checkoutLangsung(Produk $produk)
    {
        if ($produk->stok <= 0) {
            return back()->with('error', 'Stok produk habis.');
        }
        $keranjang = [
            $produk->id => [
                'produk_id' => $produk->id,
                'nama_produk' => $produk->nama_produk,
                'harga' => $produk->harga,
                'foto' => $produk->foto,
                'jumlah' => 1,
            ],
        ];

        session()->put('checkout_langsung', $keranjang);

        $subtotal = $produk->harga;
        $ongkir = 19000;
        $total = $subtotal + $ongkir;

        return view('user.produk.checkout', compact(
            'keranjang',
            'subtotal',
            'ongkir',
            'total'
        ));
    }


    public function prosesCheckout(Request $request)
    {
        // 1. Validasi data penerima dari form checkout
        $request->validate([
            'nama_penerima' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'no_wa' => 'required|string|max:20',
            'alamat' => 'required|string',
            'detail_alamat' => 'nullable|string|max:255',
            'provinsi' => 'required|string|max:100',
            'kota' => 'required|string|max:100',
            'kode_pos' => 'required|string|max:10',
            'metode_pembayaran' => 'required|string|max:100',
        ]);

        // Ambil isi keranjang dari session
        $checkoutLangsung = session()->get('checkout_langsung');

        $keranjang = !empty($checkoutLangsung)
            ? $checkoutLangsung
            : session()->get('keranjang', []);

        if (empty($keranjang)) {
            return redirect()->route('user.beranda')->with('error', 'Keranjang belanja kamu masih kosong.');
        }

        // Hitung ulang subtotal, ongkir, dan total agar aman dari manipulasi form
        $subtotal = 0;
        foreach ($keranjang as $item) {
            $subtotal += $item['harga'] * $item['jumlah'];
        }
        $ongkir = 19000;
        $total = $subtotal + $ongkir;

        // Gunakan DB Transaction agar jika satu gagal, semua dibatalkan (aman)
        DB::beginTransaction();

        try {
            // 2. Simpan data utama ke tabel pesanan
            $pesanan = Pesanan::create([
                'nama_penerima' => $request->nama_penerima,
                'email' => $request->email,
                'no_wa' => $request->no_wa,
                'alamat' => $request->alamat,
                'detail_alamat' => $request->detail_alamat,
                'provinsi' => $request->provinsi,
                'kota' => $request->kota,
                'kode_pos' => $request->kode_pos,
                'ongkir' => $ongkir,
                'total' => $total,
                'metode_pembayaran' => $request->metode_pembayaran,
                'status' => 'Sedang Diproses', // 5. Status otomatis diatur
                'no_resi' => null,
            ]);

            // 3. Simpan setiap produk ke tabel detail_pesanan
            foreach ($keranjang as $id => $item) {
                DetailPesanan::create([
                    'pesanan_id' => $pesanan->id,
                    'produk_id' => $id,
                    'nama_produk' => $item['nama_produk'],
                    'harga' => $item['harga'],
                    'jumlah' => $item['jumlah'],
                    'subtotal' => $item['harga'] * $item['jumlah'],
                ]);

                // (Opsional) Kurangi stok produk otomatis jika diperlukan
                $produk = Produk::find($id);
                if ($produk && $produk->stok >= $item['jumlah']) {
                    $produk->decrement('stok', $item['jumlah']);
                }
            }

            DB::commit();

            // 4. Kosongkan keranjang dari session setelah pesanan berhasil disimpan
            session()->forget(['keranjang', 'checkout_langsung']);

            return redirect()->route('user.beranda')->with('success', 'Pesanan berhasil dibuat dan sedang diproses!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan saat memproses pesanan: ' . $e->getMessage());
        }
    }


    private function updateKeranjangResponse($keranjang, $id)
    {
        session()->put('keranjang', $keranjang);

        $subtotal = 0;

        foreach ($keranjang as $item) {
            $subtotal += $item['harga'] * $item['jumlah'];
        }

        return response()->json([
            'jumlah' => $keranjang[$id]['jumlah'] ?? 0,
            'totalProduk' => isset($keranjang[$id])
                ? $keranjang[$id]['harga'] * $keranjang[$id]['jumlah']
                : 0,
            'subtotal' => $subtotal,
        ]);
    }

    public function katalogProduk()
    {
        $kategori = Kategori::all();

        $produk = Produk::with('kategori')->latest()->get();

        return view('user.produk.katalog', compact('produk', 'kategori'));
    }
}
