<?php
require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Pesanan;
use App\Models\Pengeluaran;
use App\Models\Sumber;
use Carbon\Carbon;

// Get Sumber
$sumberGaji = Sumber::where('nama', 'Gaji')->first();
$sumberBahanBaku = Sumber::where('nama', 'Bahan baku')->first();

// Add sample Pesanan (pemasukan) for last 5 months
for ($i = 0; $i < 5; $i++) {
    $date = Carbon::now()->subMonths($i);
    
    // Random pemasukan between 5M and 20M
    $totalPemasukan = rand(5000000, 20000000);
    
    // Add multiple pesanan per month
    $numPesanan = rand(5, 15);
    for ($j = 0; $j < $numPesanan; $j++) {
        $pesananDate = $date->copy()->addDays(rand(0, $date->daysInMonth - 1));
        Pesanan::create([
            'total' => rand(100000, 2000000),
            'status' => 'completed',
            'payment_status' => 'paid',
            'payment_method' => 'cash',
            'file_nota' => '',
            'created_at' => $pesananDate,
            'updated_at' => $pesananDate
        ]);
    }
    
    // Add sample Pengeluaran
    $totalPengeluaran = rand(3000000, 15000000);
    $numPengeluaran = rand(3, 10);
    for ($j = 0; $j < $numPengeluaran; $j++) {
        $pengeluaranDate = $date->copy()->addDays(rand(0, $date->daysInMonth - 1));
        $sumber = rand(0, 1) ? $sumberGaji : $sumberBahanBaku;
        
        Pengeluaran::create([
            'tgl_pengeluaran' => $pengeluaranDate,
            'id_sumber' => $sumber->id_sumber,
            'jumlah' => rand(500000, 5000000),
            'id_admin' => 1,
            'created_at' => $pengeluaranDate,
            'updated_at' => $pengeluaranDate
        ]);
    }
}

echo "Data sample berhasil ditambahkan!";
