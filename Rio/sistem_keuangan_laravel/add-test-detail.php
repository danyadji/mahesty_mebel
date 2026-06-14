<?php
require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Pengeluaran;
use App\Models\PengeluaranDetail;

$pengeluaran = Pengeluaran::first();

if ($pengeluaran) {
    $detail = PengeluaranDetail::create([
        'id_pengeluaran' => $pengeluaran->id_pengeluaran,
        'nama_bahan' => 'Kayu Jati',
        'ukuran' => '10 M',
        'harga_satuan' => 50000,
        'jumlah_item' => 10,
        'total_harga' => 500000
    ]);
    
    echo 'Test detail created!';
}
