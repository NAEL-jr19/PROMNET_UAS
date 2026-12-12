<?php
 
namespace App\Http\Controllers\Admin;
 
use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Kategori;
 
class DashboardController extends Controller
{
    public function index()
    {
        $totalProduk     = Produk::count();
        $produkTersedia  = Produk::where('stok', '>', 0)->count();
        $produkHabis     = Produk::where('stok', 0)->count();
        $totalKategori = Kategori::count();
 
        return view('admin.dashboard', compact(
            'totalProduk', 'produkTersedia', 'produkHabis', 'totalKategori'
        ));
    }
}