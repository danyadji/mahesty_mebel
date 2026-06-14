<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengeluaran_detail', function (Blueprint $table) {
            $table->id('id_pengeluaran_detail');
            $table->unsignedBigInteger('id_pengeluaran');
            $table->string('nama_penerima')->default('');
            $table->integer('kehadiran')->default(0);
            $table->enum('bon', ['Y', 'T'])->default('T');
            $table->string('nama_bahan')->default('');
            $table->string('ukuran', 100)->default('');
            $table->integer('harga_satuan')->default(0);
            $table->integer('jumlah_item')->default(1);
            $table->integer('total_harga')->default(0);
            $table->text('keperluan')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->foreign('id_pengeluaran')->references('id_pengeluaran')->on('pengeluaran')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengeluaran_detail');
    }
};
