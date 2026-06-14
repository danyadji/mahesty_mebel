<?php
require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Sumber;
use App\Models\Pengeluaran;

$sumber = Sumber::first();
echo "Sumber ID: " . $sumber->id_sumber . "\n";
echo "Nama Sumber: " . $sumber->nama . "\n";

try {
    $pengeluaran = Pengeluaran::create([
        'tgl_pengeluaran' => now()->toDateString(),
        'id_sumber' => $sumber->id_sumber,
        'jumlah' => 500000,
        'id_admin' => 1
    ]);
    
    echo "Pengeluaran berhasil dibuat! ID: " . $pengeluaran->id_pengeluaran . "\n";
    echo "Total data pengeluaran: " . Pengeluaran::count() . "\n";
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString() . "\n";
}
