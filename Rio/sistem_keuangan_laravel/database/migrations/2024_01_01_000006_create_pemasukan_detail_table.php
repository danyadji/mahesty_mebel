<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pemasukan_detail', function (Blueprint $table) {
            $table->id('id_pemasukan_detail');
            $table->unsignedBigInteger('id_pemasukan');
            $table->string('nama_barang');
            $table->integer('jumlah_barang')->default(1);
            $table->integer('harga_satuan')->default(0);
            $table->integer('total_harga')->default(0);
            $table->timestamps();

            $table->foreign('id_pemasukan')->references('id_pemasukan')->on('pemasukan')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemasukan_detail');
    }
};
