<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pesanan;
use App\Models\Pengeluaran;
use Carbon\Carbon;
use Dompdf\Dompdf;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $filterType = $request->input('filterType', 'tanggal');
        $startDate = $request->input('startDate');
        $endDate = $request->input('endDate');
        $startMonth = $request->input('startMonth');
        $endMonth = $request->input('endMonth');
        
        $jmlPengeluaran = 0;
        $totalPengeluaran = 0;
        $jmlPemasukan = 0;
        $totalPemasukan = 0;
        
        if ($filterType === 'bulan' && $startMonth && $endMonth) {
            $start = Carbon::createFromFormat('Y-m', $startMonth)->startOfMonth();
            $end = Carbon::createFromFormat('Y-m', $endMonth)->endOfMonth();
            $startDate = $start->format('d/m/Y');
            $endDate = $end->format('d/m/Y');
        } elseif ($startDate && $endDate) {
            $start = Carbon::createFromFormat('d/m/Y', $startDate)->startOfDay();
            $end = Carbon::createFromFormat('d/m/Y', $endDate)->endOfDay();
        }
        
        if (isset($start) && isset($end)) {
            $jmlPengeluaran = Pengeluaran::whereBetween('tanggal_pengeluaran', [$start, $end])->count();
            $totalPengeluaran = Pengeluaran::whereBetween('tanggal_pengeluaran', [$start, $end])->sum('Jumlah');
            
            $jmlPemasukan = Pesanan::whereBetween('created_at', [$start, $end])->count();
            $totalPemasukan = Pesanan::whereBetween('created_at', [$start, $end])->sum('total');
        }
        
        $laba = $totalPemasukan - $totalPengeluaran;
        $rugi = $laba < 0 ? abs($laba) : 0;
        
        return view('laporan.index', compact(
            'filterType',
            'startDate',
            'endDate',
            'startMonth',
            'endMonth',
            'jmlPengeluaran',
            'totalPengeluaran',
            'jmlPemasukan',
            'totalPemasukan',
            'laba',
            'rugi'
        ));
    }
    
    public function downloadPDF(Request $request)
    {
        $startDate = $request->input('startDate');
        $endDate = $request->input('endDate');
        
        $periode = 'Semua Periode';
        $pesananList = collect();
        $pengeluaranList = collect();
        $totalPemasukan = 0;
        $totalPengeluaran = 0;
        
        if ($startDate && $endDate) {
            $start = Carbon::createFromFormat('d/m/Y', $startDate)->startOfDay();
            $end = Carbon::createFromFormat('d/m/Y', $endDate)->endOfDay();
            
            $periode = Carbon::createFromFormat('d/m/Y', $startDate)->format('d F Y') . ' s/d ' .
                       Carbon::createFromFormat('d/m/Y', $endDate)->format('d F Y');
            
            $pesananList = Pesanan::whereBetween('created_at', [$start, $end])->get();
            $pengeluaranList = Pengeluaran::with(['sumber', 'details'])
                                         ->whereBetween('tanggal_pengeluaran', [$start, $end])
                                         ->get();
            
            $totalPemasukan = $pesananList->sum('total');
            $totalPengeluaran = $pengeluaranList->sum('Jumlah');
        } else {
            $pesananList = Pesanan::all();
            $pengeluaranList = Pengeluaran::with(['sumber', 'details'])->get();
            $totalPemasukan = $pesananList->sum('total');
            $totalPengeluaran = $pengeluaranList->sum('Jumlah');
        }
        
        $saldo = $totalPemasukan - $totalPengeluaran;
        
        // Use Dompdf
        $html = view('laporan.pdf', compact(
            'periode',
            'pesananList',
            'pengeluaranList',
            'totalPemasukan',
            'totalPengeluaran',
            'saldo'
        ))->render();
        
        $options = new \Dompdf\Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        $options->set('chroot', base_path());

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        return $dompdf->stream('laporan_keuangan_' . date('YmdHis') . '.pdf', ['Attachment' => 1]);
    }
}
