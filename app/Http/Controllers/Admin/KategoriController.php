<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KategoriController extends Controller
{
    public function index()
    {
        // withCount menambah kolom produk_count (jumlah produk per kategori)
        $kategori = Kategori::withCount('produk')->orderBy('nama_kategori')->get();

        return view('admin.kategori.index', compact('kategori'));
    }

    public function create()
    {
        $kategori = new Kategori();

        return view('admin.kategori.create', compact('kategori'));
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        if ($request->hasFile('foto_kategori')) {
            $path = $request->file('foto_kategori')->store('foto_kategori', 'public');
            $data['foto'] = basename($path);
        }

        unset($data['foto_kategori']);

        Kategori::create($data);

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(Kategori $kategori)
    {
        return view('admin.kategori.edit', compact('kategori'));
    }

    public function update(Request $request, Kategori $kategori)
    {
        $data = $this->validasi($request, $kategori);

        if ($request->hasFile('foto_kategori')) {
            // Hapus foto lama jika ada
            if ($kategori->foto && Storage::disk('public')->exists('foto_kategori/' . $kategori->foto)) {
                Storage::disk('public')->delete('foto_kategori/' . $kategori->foto);
            }

            $path = $request->file('foto_kategori')->store('foto_kategori', 'public');
            $data['foto'] = basename($path);
        }

        unset($data['foto_kategori']);

        $kategori->update($data);

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Kategori $kategori)
    {
        // Cek apakah kategori masih memiliki produk (restrictOnDelete)
        if ($kategori->produk()->exists()) {
            return redirect()->route('admin.kategori.index')
                ->with('error', 'Kategori "' . $kategori->nama_kategori . '" tidak dapat dihapus karena masih memiliki produk.');
        }

        // Hapus file foto dari storage jika ada
        if ($kategori->foto && Storage::disk('public')->exists('foto_kategori/' . $kategori->foto)) {
            Storage::disk('public')->delete('foto_kategori/' . $kategori->foto);
        }

        $kategori->delete();

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori "' . $kategori->nama_kategori . '" berhasil dihapus.');
    }

    private function validasi(Request $request, ?Kategori $kategori = null): array
    {
        // Wajib diisi saat tambah baru, opsional (nullable) saat edit
        $ruleFoto = $kategori ? 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048' : 'required|image|mimes:jpg,jpeg,png,webp|max:2048';

        return $request->validate([
            'nama_kategori' => 'required|string|max:100',
            'foto_kategori' => $ruleFoto,
        ], [
            'required' => ':attribute wajib diisi.',
            'max' => ':attribute terlalu panjang / ukuran file melebihi batas.',
            'image' => ':attribute harus berupa file gambar.',
            'mimes' => ':attribute harus berformat jpg, jpeg, png, atau webp.',
        ], [
            'nama_kategori' => 'Nama kategori',
            'foto_kategori' => 'Foto kategori',
        ]);
    }
}
