<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pesanan', function (Blueprint $table) {
            $table->id();
            $table->string('nama_penerima');
            $table->string('email');
            $table->string('no_wa');
            $table->text('alamat');
            $table->string('detail_alamat')->nullable();
            $table->string('provinsi');
            $table->string('kota');
            $table->string('kode_pos', 10);
            $table->integer('ongkir');
            $table->integer('total');
            $table->string('metode_pembayaran');
            $table->string('status')->default('Sedang Diproses');
            $table->string('no_resi')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};
