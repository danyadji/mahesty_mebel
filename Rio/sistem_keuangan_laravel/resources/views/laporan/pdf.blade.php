<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan Lengkap</title>
    <style>
        * { font-family: Arial, sans-serif; }
        .header { margin-bottom: 20px; }
        .header .logo { width: 100px; height: 100px; float: left; margin-right: 15px; }
        .header .company-info { overflow: hidden; padding-top: 25px; }
        .header h1 { margin: 0; font-size: 22px; }
        .header p { margin: 2px 0; font-size: 12px; }
        .divider { border-bottom: 2px solid #000; margin: 15px 0; }
        h2 { text-align: center; margin-top: 30px; font-size: 18px; }
        .periode { text-align: center; margin-bottom: 25px; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; font-size: 12px; }
        th, td { border: 1px solid #000; padding: 8px; }
        th { background-color: #f0f0f0; }
        .saldo-red { color: #ff0000; font-weight: bold; }
        .saldo-green { color: #008000; font-weight: bold; }
        .footer { margin-top: 50px; text-align: right; font-size: 12px; }
    </style>
</head>
<body>
    <div class="header">
        <img src="{{ public_path('img/logo_mahesty_mebel.png') }}" class="logo">
        <div class="company-info">
            <h1>Mahesty Mebel</h1>
            <p>Jl.Raya Tajem Kajsoka Maguwoharjo, Sleman, Daerah Istimewa Yogyakarta</p>
        </div>
    </div>
    <div class="divider"></div>
    <h2>LAPORAN KEUANGAN LENGKAP</h2>
    <div class="periode">Periode: {{ $periode }}</div>

    <h3>Ringkasan</h3>
    <table>
        <tr>
            <td style="width: 30%;">Total Pemasukan (Pesanan)</td>
            <td>Rp. {{ number_format($totalPemasukan, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Total Pengeluaran</td>
            <td>Rp. {{ number_format($totalPengeluaran, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Saldo Akhir (Selisih)</td>
            <td class="{{ $saldo >= 0 ? 'saldo-green' : 'saldo-red' }}">
                Rp. {{ number_format($saldo, 0, ',', '.') }}</td>
        </tr>
    </table>

    <h3>1. Data Pesanan (Pemasukan)</h3>
    <table>
        <thead>
            <tr>
                <th>ID Pesanan</th>
                <th>Tanggal</th>
                <th>Status</th>
                <th>Payment Status</th>
                <th>Payment Method</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @if(count($pesananList))
            @foreach($pesananList as $pesanan)
            <tr>
                <td>{{ $pesanan->id_pesanan }}</td>
                <td>{{ date('d/m/Y', strtotime($pesanan->created_at)) }}</td>
                <td>{{ $pesanan->status }}</td>
                <td>{{ $pesanan->payment_status }}</td>
                <td>{{ $pesanan->payment_method }}</td>
                <td style="text-align: right;">Rp. {{ number_format($pesanan->total, 0, ',', '.') }}</td>
            </tr>
            @endforeach
            @else
            <tr>
                <td colspan="6" style="text-align: center;">Tidak ada data</td>
            </tr>
            @endif
            <tr>
                <td colspan="5" style="text-align: right; font-weight: bold;">TOTAL PEMASUKAN</td>
                <td style="text-align: right; font-weight: bold;">Rp. {{ number_format($totalPemasukan, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <h3>2. Data Pengeluaran</h3>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Tanggal</th>
                <th>Tujuan</th>
                <th>Rincian Detail</th>
                <th>Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @if(count($pengeluaranList) > 0)
            @foreach($pengeluaranList as $pengeluaran)
            <tr>
                <td>{{ $pengeluaran->id_pengeluaran }}</td>
                <td>{{ date('d/m/Y', strtotime($pengeluaran->tgl_pengeluaran)) }}</td>
                <td>{{ optional($pengeluaran->sumber)->nama ?? '-' }}</td>
                <td>
                    @if(count($pengeluaran->details) > 0)
                    <ul style="margin: 0; padding-left: 15px;">
                        @foreach($pengeluaran->details as $detail)
                        <li>
                            @if($detail->tujuan == 'Gaji')
                            {{ $detail->nama_karyawan }} (Kehadiran: {{ $detail->kehadiran }} hari, Bon: {{ $detail->bon ? 'Ya' : 'Tidak' }})
                            @elseif($detail->tujuan == 'Bahan baku')
                            {{ $detail->nama_bahan }} (Ukuran: {{ $detail->ukuran }}, Harga: Rp. {{ number_format($detail->harga, 0, ',', '.') }}, Qty: {{ $detail->qty }})
                            @elseif($detail->tujuan == 'Operasional')
                            {{ $detail->keperluan }}
                            @elseif($detail->tujuan == 'Uang darurat')
                            {{ $detail->keterangan ?? '-' }}
                            @endif
                        </li>
                        @endforeach
                    </ul>
                    @else
                    -
                    @endif
                </td>
                <td style="text-align: right;">Rp. {{ number_format($pengeluaran->jumlah, 0, ',', '.') }}</td>
            </tr>
            @endforeach
            @else
            <tr>
                <td colspan="5" style="text-align: center;">Tidak ada data</td>
            </tr>
            @endif
            <tr>
                <td colspan="4" style="text-align: right; font-weight: bold;">TOTAL PENGELUARAN</td>
                <td style="text-align: right; font-weight: bold;">Rp. {{ number_format($totalPengeluaran, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        <p>Yogyakarta, {{ date('d F Y') }}</p>
        <p style="margin-top: 50px; font-weight: bold;">Admin</p>
    </div>
</body>
</html>
