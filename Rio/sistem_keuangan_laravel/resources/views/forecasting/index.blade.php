@extends('layouts.app')

@section('title', 'Forecasting')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Forecasting</h1>
    <div class="d-flex align-items-center">
        <small class="mr-2">Rentang bulan</small>
        <input type="month" class="form-control form-control-sm mr-2" id="startMonth" name="startMonth" value="{{ $startMonthParam }}">
        <span class="mr-2">s/d</span>
        <input type="month" class="form-control form-control-sm mr-2" id="endMonth" name="endMonth" value="{{ $endMonthParam }}">
        <button class="btn btn-primary btn-sm mr-2" id="btnTerapkan" onclick="terapkanFilter()">Terapkan</button>
        <button class="btn btn-secondary btn-sm" onclick="resetFilter()">Reset</button>
    </div>
</div>

<div class="alert alert-info mb-4" role="alert">
    Analisis peramalan (forecasting) ini menggunakan metode <strong>Simple Moving Average (SMA)</strong> untuk memprediksi kondisi keuangan di bulan mendatang. Perhitungan dilakukan dengan mengambil rata-rata dari data historis pada rentang bulan yang dipilih, kemudian diproyeksikan ke jumlah hari pada bulan berikutnya untuk memberikan estimasi pemasukan, pengeluaran, dan saldo.
</div>

<div class="row mb-4">
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Prediksi Pemasukan</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">Rp. {{ number_format($prediksiPemasukan ?? 0, 0, ',', '.') }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-danger shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Prediksi Pengeluaran</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">Rp. {{ number_format($prediksiPengeluaran ?? 0, 0, ',', '.') }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-chart-area fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Prediksi Saldo</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">Rp. {{ number_format($prediksiSaldo ?? 0, 0, ',', '.') }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-wallet fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@if(!$hasData)
<div class="alert alert-info mb-4" role="alert">
    Silakan pilih rentang bulan terlebih dahulu untuk melihat hasil forecasting.
</div>
@else
<div class="row">
    <div class="col-xl-8 col-lg-7">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Grafik Per Bulan (Rentang {{ $startMonthDisplay }} s/d {{ $endMonthDisplay }})</h6>
            </div>
            <div class="card-body">
                <div class="chart-area">
                    <canvas id="myAreaChart"></canvas>
                </div>
                <p class="small text-gray-500 mt-2">Data acuan digunakan untuk memproyeksikan total bulan depan berdasarkan rata-rata harian.</p>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-lg-5">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Prediksi Bulan Depan</h6>
            </div>
            <div class="card-body">
                <div class="text-xs font-weight-bold text-gray-700 mb-3">Berdasarkan rentang yang dipilih.</div>

                <div class="mb-3">
                    <span class="badge badge-success">Pemasukan bulan lalu: Rp. {{ number_format($totalPemasukanLalu ?? 0, 0, ',', '.') }}</span>
                    <span class="badge badge-danger">Pengeluaran bulan lalu: Rp. {{ number_format($totalPengeluaranLalu ?? 0, 0, ',', '.') }}</span>
                </div>

                <div class="mb-3">
                    <span class="badge badge-secondary">Rata-rata harian: Inc: Rp. {{ number_format($rataRataPemasukan ?? 0, 0, ',', '.') }} | Exp: Rp. {{ number_format($rataRataPengeluaran ?? 0, 0, ',', '.') }}</span>
                </div>

                <hr>
                <div class="mb-3">
                    <h6 class="font-weight-bold text-gray-700">Rekomendasi Perbaikan</h6>
                    <ul>
                        <li class="text-gray-600">Kinerja diprediksi stabil; lanjutkan pemantauan dan lakukan optimasi ringan.</li>
                    </ul>
                </div>

                <div class="row">
                    <div class="col-12 mb-3">
                        <div class="card border-left-success shadow py-2">
                            <div class="card-body">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Prediksi Pemasukan</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">Rp. {{ number_format($prediksiPemasukan ?? 0, 0, ',', '.') }}</div>
                                <div class="text-xs text-gray-500">Growth: {{ $growthPemasukan }}%</div>
                                <div class="col-auto">
                                    <i class="fas fa-dollar-sign fa-2x text-gray-300 float-right" style="margin-top: -40px;"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 mb-3">
                        <div class="card border-left-danger shadow py-2">
                            <div class="card-body">
                                <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Prediksi Pengeluaran</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">Rp. {{ number_format($prediksiPengeluaran ?? 0, 0, ',', '.') }}</div>
                                <div class="text-xs text-gray-500">Growth: {{ $growthPengeluaran }}%</div>
                                <div class="col-auto">
                                    <i class="fas fa-receipt fa-2x text-gray-300 float-right" style="margin-top: -40px;"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="card border-left-primary shadow py-2">
                            <div class="card-body">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Prediksi Saldo</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">Rp. {{ number_format($prediksiSaldo ?? 0, 0, ',', '.') }}</div>
                                <div class="text-xs text-gray-500">Rasio Blaye: 0.0%</div>
                                <div class="col-auto">
                                    <i class="fas fa-balance-scale fa-2x text-gray-300 float-right" style="margin-top: -40px;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<footer class="sticky-footer bg-white mt-4">
    <div class="container my-auto">
        <div class="copyright text-center my-auto">
            <span class="text-gray-500">Mahesty Mebel {{ date('Y') }}</span>
        </div>
    </div>
</footer>
@endsection

@section('scripts')
<script src="{{ asset('vendor/chart.js/Chart.min.js') }}"></script>
<script type="text/javascript">
@if($hasData)
var ctx = document.getElementById("myAreaChart");
var myLineChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: @json($chartLabels),
        datasets: [{
            label: "Pemasukan per Bulan",
            lineTension: 0.3,
            backgroundColor: "rgba(78, 115, 223, 0.05)",
            borderColor: "rgba(28, 200, 138, 1)",
            pointRadius: 3,
            pointBackgroundColor: "rgba(28, 200, 138, 1)",
            pointBorderColor: "rgba(28, 200, 138, 1)",
            pointHoverRadius: 3,
            pointHoverBackgroundColor: "rgba(28, 200, 138, 1)",
            pointHoverBorderColor: "rgba(28, 200, 138, 1)",
            pointHitRadius: 10,
            pointBorderWidth: 2,
            data: @json($chartPemasukan),
        }, {
            label: "Pengeluaran per Bulan",
            lineTension: 0.3,
            backgroundColor: "rgba(231, 74, 59, 0.05)",
            borderColor: "rgba(231, 74, 59, 1)",
            pointRadius: 3,
            pointBackgroundColor: "rgba(231, 74, 59, 1)",
            pointBorderColor: "rgba(231, 74, 59, 1)",
            pointHoverRadius: 3,
            pointHoverBackgroundColor: "rgba(231, 74, 59, 1)",
            pointHoverBorderColor: "rgba(231, 74, 59, 1)",
            pointHitRadius: 10,
            pointBorderWidth: 2,
            data: @json($chartPengeluaran),
        }],
    },
    options: {
        maintainAspectRatio: false,
        layout: { padding: { left: 10, right: 25, top: 25, bottom: 0 } },
        scales: {
            xAxes: [{ gridLines: { display: false, drawBorder: false }, ticks: { maxTicksLimit: 7 } }],
            yAxes: [{
                ticks: {
                    maxTicksLimit: 5,
                    padding: 10,
                    callback: function(value) { return 'Rp. ' + value.toLocaleString(); }
                },
                gridLines: { color: "rgb(234, 236, 244)", zeroLineColor: "rgb(234, 236, 244)", drawBorder: false, borderDash: [2], zeroLineBorderDash: [2] }
            }],
        },
        legend: { display: true, position: 'top' },
        tooltips: {
            backgroundColor: "rgb(255,255,255)",
            bodyFontColor: "#858796",
            titleMarginBottom: 10,
            titleFontColor: '#6e707e',
            titleFontSize: 14,
            borderColor: '#dddfeb',
            borderWidth: 1,
            xPadding: 15,
            yPadding: 15,
            displayColors: false,
            intersect: false,
            mode: 'index',
            caretPadding: 10,
            callbacks: {
                label: function(tooltipItem, chart) { return 'Rp. ' + tooltipItem.yLabel.toLocaleString(); }
            }
        }
    }
});
@endif

function terapkanFilter() {
    const startMonth = document.getElementById('startMonth').value;
    const endMonth = document.getElementById('endMonth').value;
    window.location.href = `?startMonth=${startMonth}&endMonth=${endMonth}`;
}

function resetFilter() {
    window.location.href = `?`;
}
</script>
@endsection
