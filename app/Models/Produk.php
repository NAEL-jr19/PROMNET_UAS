<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    // Nama tabel database
    protected $table = 'produk';

    // Kolom yang boleh diisi secara massal
    protected $fillable = [
        'kategori_id',
        'nama_produk',
        'merek',
        'deskripsi',
        'harga',
        'stok',
        'foto',
    ];

    // Relasi: Produk dimiliki oleh satu Kategori
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }
}