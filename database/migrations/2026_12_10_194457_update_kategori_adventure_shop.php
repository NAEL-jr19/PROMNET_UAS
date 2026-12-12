<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // hapus kategori lama
        DB::table('kategori')->delete();

        // tambah kategori baru
        $now = now();

        DB::table('kategori')->insert([
            [
                'nama_kategori' => 'Gunung',
                'foto' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama_kategori' => 'Pantai & Laut',
                'foto' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama_kategori' => 'Survival & Outdoor',
                'foto' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};



