<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pemasukan', function (Blueprint $table) {
            $table->id('id_pemasukan');
            $table->date('tgl_pemasukan');
            $table->integer('jumlah');
            $table->unsignedBigInteger('id_sumber');
            $table->string('nama_barang')->default('');
            $table->integer('harga_barang')->default(0);
            $table->integer('total')->default(0);
            $table->string('no_nota', 50)->default('');
            $table->string('nama_pembeli')->default('');
            $table->string('file_nota')->default('');
            $table->string('file_hash', 64)->default('');
            $table->timestamps();

            $table->foreign('id_sumber')->references('id_sumber')->on('sumber');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemasukan');
    }
};
