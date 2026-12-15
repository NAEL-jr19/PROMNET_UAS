<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $table = 'pesanan';

    protected $fillable = [
        'nama_penerima',
        'email',
        'no_wa',
        'alamat',
        'detail_alamat',
        'provinsi',
        'kota',
        'kode_pos',
        'ongkir',
        'total',
        'metode_pembayaran',
        'status',
        'no_resi',
    ];

    public function detailPesanan()
    {
        return $this->hasMany(DetailPesanan::class, 'pesanan_id');
    }

}
