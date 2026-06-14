<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pemasukan;
use App\Models\Pengeluaran;
use App\Models\Pesanan;
use Carbon\Carbon;

class ForecastingController extends Controller
{
    public function index(Request $request)
    {
        $hasData = false;
        $startMonthParam = $request->input('startMonth');
        $endMonthParam = $request->input('endMonth');
        
        $prediksiPemasukan = 0;
        $prediksiPengeluaran = 0;
        $prediksiSaldo = 0;
        $totalPemasukanLalu = 0;
        $totalPengeluaranLalu = 0;
        $rataRataPemasukan = 0;
        $rataRataPengeluaran = 0;
        $growthPemasukan = 0;
        $growthPengeluaran = 0;
        $chartLabels = [];
        $chartPemasukan = [];
        $chartPengeluaran = [];
        
        $startMonthDisplay = null;
        $endMonthDisplay = null;

        if ($startMonthParam && $endMonthParam) {
            $hasData = true;

            $startDate = Carbon::createFromFormat('Y-m', $startMonthParam)->startOfMonth();
            $endDate = Carbon::createFromFormat('Y-m', $endMonthParam)->endOfMonth();

            $currentDate = $startDate->copy();
            $totalPemasukan = 0;
            $totalPengeluaran = 0;
            $totalDays = 0;

            while ($currentDate->lte($endDate)) {
                $monthYear = $currentDate->format('M Y');
                $monthStart = $currentDate->copy()->startOfMonth();
                $monthEnd = $currentDate->copy()->endOfMonth();

                $pemasukanBulanan = Pesanan::whereBetween('created_at', [$monthStart, $monthEnd])->sum('total');
                $pengeluaranBulanan = Pengeluaran::whereBetween('tanggal_pengeluaran', [$monthStart, $monthEnd])->sum('Jumlah');

                $chartLabels[] = $monthYear;
                $chartPemasukan[] = $pemasukanBulanan;
                $chartPengeluaran[] = $pengeluaranBulanan;

                $totalPemasukan += $pemasukanBulanan;
                $totalPengeluaran += $pengeluaranBulanan;
                $totalDays += $monthStart->daysInMonth;

                if ($currentDate->gte($endDate->copy()->startOfMonth())) {
                    $totalPemasukanLalu = $pemasukanBulanan;
                    $totalPengeluaranLalu = $pengeluaranBulanan;
                }

                $currentDate->addMonth();
            }

            if ($totalDays > 0) {
                $rataRataPemasukan = $totalPemasukan / $totalDays;
                $rataRataPengeluaran = $totalPengeluaran / $totalDays;
            }

            $nextMonth = $endDate->copy()->addMonth();
            $daysInNextMonth = $nextMonth->daysInMonth;
            $prediksiPemasukan = $rataRataPemasukan * $daysInNextMonth;
            $prediksiPengeluaran = $rataRataPengeluaran * $daysInNextMonth;
            $prediksiSaldo = $prediksiPemasukan - $prediksiPengeluaran;

            $growthPemasukan = $totalPemasukanLalu > 0 ? round((($prediksiPemasukan - $totalPemasukanLalu) / $totalPemasukanLalu) * 100, 1) : 0;
            $growthPengeluaran = $totalPengeluaranLalu > 0 ? round((($prediksiPengeluaran - $totalPengeluaranLalu) / $totalPengeluaranLalu) * 100, 1) : 0;

            $startMonthDisplay = Carbon::createFromFormat('Y-m', $startMonthParam)->format('F Y');
            $endMonthDisplay = Carbon::createFromFormat('Y-m', $endMonthParam)->format('F Y');
        }

        return view('forecasting.index', compact(
            'hasData',
            'startMonthParam',
            'endMonthParam',
            'startMonthDisplay',
            'endMonthDisplay',
            'prediksiPemasukan',
            'prediksiPengeluaran',
            'prediksiSaldo',
            'totalPemasukanLalu',
            'totalPengeluaranLalu',
            'rataRataPemasukan',
            'rataRataPengeluaran',
            'growthPemasukan',
            'growthPengeluaran',
            'chartLabels',
            'chartPemasukan',
            'chartPengeluaran'
        ));
    }
}
