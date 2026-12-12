<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;

class HomeController extends Controller
{
    public function beranda()
    {
        $kategori = Kategori::with('produk')->get();

        $produk = Produk::with('kategori')->latest()->take(8)->get();   
        return view('user.home', compact('kategori', 'produk'));
    }

    public function katalogProduk()
    {
        $kategori = Kategori::all();

        $produk = Produk::with('kategori')->latest()->get();

        return view('user.produk.katalog', compact('produk', 'kategori'));
    }
}
