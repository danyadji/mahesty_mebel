<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengeluaran', function (Blueprint $table) {
            $table->id('id_pengeluaran');
            $table->date('tgl_pengeluaran');
            $table->integer('jumlah');
            $table->unsignedBigInteger('id_sumber');
            $table->timestamps();

            $table->foreign('id_sumber')->references('id_sumber')->on('sumber');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengeluaran');
    }
};
