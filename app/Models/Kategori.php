<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
 
class Kategori extends Model
{
    // Nama tabel ditulis manual karena Laravel akan menebak "kategoris"
    protected $table = 'kategori';
 
    // Kolom yang boleh diisi secara massal (create / update)
    protected $fillable = ['nama_kategori', 'foto'];
 
    // Satu kategori memiliki banyak produk
    public function produk()
    {
        return $this->hasMany(Produk::class, 'kategori_id');
    }
}