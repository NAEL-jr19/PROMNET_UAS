<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $query = Produk::with('kategori');

        if ($request->filled('q')) {
            $keyword = $request->q;

            $query->where(function ($q) use ($keyword) {
                $q->where('nama_produk', 'like', "%{$keyword}%")
                    ->orWhere('merek', 'like', "%{$keyword}%")
                    ->orWhere('deskripsi', 'like', "%{$keyword}%")
                    ->orWhereHas('kategori', function ($kategori) use ($keyword) {
                        $kategori->where('nama_kategori', 'like', "%{$keyword}%");
                    });
            });
        }

        $produk = $query->orderBy('nama_produk')->get();

        return view('admin.data-produk', compact('produk'));
    }

    public function create()
    {
        $kategori = Kategori::orderBy('nama_kategori')->get();
        $produk = new Produk();

        return view('admin.produk.create', compact('kategori', 'produk'));
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('foto_produk', 'public');
            $data['foto'] = basename($path);
        }

        Produk::create($data);

        return redirect()->route('admin.produk.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    /**
     * Aturan validasi yang dipakai bersama oleh store() dan update().
     */
    private function validasi(Request $request): array
    {
        return $request->validate([
            'kategori_id' => 'required|exists:kategori,id',
            'nama_produk' => 'required|string|max:150',
            'merek' => 'nullable|string|max:100',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ], [
            'required' => ':attribute wajib diisi.',
            'string' => ':attribute harus berupa teks.',
            'integer' => ':attribute harus berupa angka bulat.',
            'max' => ':attribute melebihi batas yang diizinkan.',
            'min' => ':attribute kurang dari batas yang diizinkan.',
            'exists' => 'Kategori yang dipilih tidak valid.',
            'image' => ':attribute harus berupa file gambar.',
            'mimes' => 'Format :attribute harus jpeg, png, jpg, atau webp.',
        ], [
            'kategori_id' => 'Kategori',
            'nama_produk' => 'Nama produk',
            'merek' => 'Merek',
            'deskripsi' => 'Deskripsi',
            'harga' => 'Harga',
            'stok' => 'Stok',
            'foto' => 'Foto produk',
        ]);
    }

    public function show(Produk $produk)
    {
        return view('admin.produk.show', compact('produk'));
    }

    public function edit(Produk $produk)
    {
        $kategori = Kategori::orderBy('nama_kategori')->get();

        return view('admin.produk.edit', compact('produk', 'kategori'));
    }

    public function update(Request $request, Produk $produk)
    {
        $data = $this->validasi($request);

        if ($request->hasFile('foto')) {

            if ($produk->foto) {
                Storage::disk('public')->delete($produk->foto);
            }

            $path = $request->file('foto')->store('foto_produk', 'public');
            $data['foto'] = basename($path);
        } else {
            unset($data['foto']);
        }

        $produk->update($data);

        return redirect()->route('admin.produk.index')
            ->with('success', 'Data produk berhasil diperbarui.');
    }

    public function destroy(Produk $produk)
    {
        if ($produk->foto) {
            Storage::disk('public')->delete($produk->foto);
        }

        $namaProduk = $produk->nama_produk;

        $produk->delete();

        return redirect()->route('admin.produk.index')
            ->with('success', 'Produk "' . $namaProduk . '" berhasil dihapus.');
    }
}