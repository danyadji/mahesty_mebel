<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pesanan;
use App\Models\Pengeluaran;

class DashboardController extends Controller
{
    public function index()
    {
        // Pengeluaran hari ini
        $pengeluaran_hari_ini = Pengeluaran::whereDate('tanggal_pengeluaran', today())->sum('Jumlah') ?? 0;
        
        // Pemasukan hari ini (dari pesanan)
        $pemasukan_hari_ini = Pesanan::whereDate('created_at', today())->sum('total') ?? 0;
        
        // Total pemasukan
        $jumlahmasuk = Pesanan::sum('total') ?? 0;
        
        // Total pengeluaran
        $jumlahkeluar = Pengeluaran::sum('Jumlah') ?? 0;
        
        // Sisa uang
        $uang = $jumlahmasuk - $jumlahkeluar;
        
        // Data untuk chart 7 hari terakhir
        $tujuhhari = Pesanan::whereDate('created_at', today()->subDays(7))->sum('total') ?? 0;
        $enamhari = Pesanan::whereDate('created_at', today()->subDays(6))->sum('total') ?? 0;
        $limahari = Pesanan::whereDate('created_at', today()->subDays(5))->sum('total') ?? 0;
        $empathari = Pesanan::whereDate('created_at', today()->subDays(4))->sum('total') ?? 0;
        $tigahari = Pesanan::whereDate('created_at', today()->subDays(3))->sum('total') ?? 0;
        $duahari = Pesanan::whereDate('created_at', today()->subDays(2))->sum('total') ?? 0;
        $satuhari = Pesanan::whereDate('created_at', today()->subDays(1))->sum('total') ?? 0;
        
        // Warna dan value untuk progress bar
        if ($uang < 1) {
            $warna = 'danger';
            $value = 0;
        } elseif ($uang >= 1 && $uang < 1000000) {
            $warna = 'warning';
            $value = 1;
        } else {
            $warna = 'info';
            $value = min($uang / 10000, 100);
        }
        
        return view('dashboard.index', compact(
            'pengeluaran_hari_ini', 'pemasukan_hari_ini', 
            'jumlahmasuk', 'jumlahkeluar', 'uang',
            'tujuhhari', 'enamhari', 'limahari', 'empathari', 
            'tigahari', 'duahari', 'satuhari',
            'warna', 'value'
        ));
    }
}
