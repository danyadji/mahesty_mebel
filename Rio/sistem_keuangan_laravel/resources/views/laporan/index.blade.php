@extends('layouts.app')

@section('styles')
<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
@endsection

@section('title', 'Laporan')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div class="d-flex align-items-center flex-wrap">
        <span class="mr-2 font-weight-bold text-gray-800">Filter:</span>
        <select class="form-control form-control-sm mr-3" id="filterType" style="width: auto;" onchange="toggleFilterType(this.value)">
            <option value="tanggal" {{ $filterType === 'tanggal' ? 'selected' : '' }}>Rentang Tanggal</option>
            <option value="bulan" {{ $filterType === 'bulan' ? 'selected' : '' }}>Rentang Bulan</option>
        </select>
        
        <!-- Rentang Tanggal -->
        <div id="filterTanggalSection" class="align-items-center mr-3" style="display: {{ $filterType === 'tanggal' ? 'flex' : 'none' }} !important;">
            <input type="text" class="form-control form-control-sm mr-2" id="startDate" name="startDate" placeholder="dd/mm/yyyy" value="{{ $startDate }}" style="width: 120px;" readonly>
            <span class="mr-2">s/d</span>
            <input type="text" class="form-control form-control-sm mr-2" id="endDate" name="endDate" placeholder="dd/mm/yyyy" value="{{ $endDate }}" style="width: 120px;" readonly>
        </div>

        <!-- Rentang Bulan -->
        <div id="filterBulanSection" class="align-items-center mr-3" style="display: {{ $filterType === 'bulan' ? 'flex' : 'none' }} !important;">
            <input type="month" class="form-control form-control-sm mr-2" id="startMonth" name="startMonth" value="{{ $startMonth ?? '' }}" style="width: 160px;">
            <span class="mr-2">s/d</span>
            <input type="month" class="form-control form-control-sm mr-2" id="endMonth" name="endMonth" value="{{ $endMonth ?? '' }}" style="width: 160px;">
        </div>

        <button class="btn btn-primary btn-sm mr-2" id="btnTerapkan" onclick="terapkanFilter()">Terapkan</button>
        <button class="btn btn-secondary btn-sm" onclick="resetFilter()">Reset</button>
    </div>
    <a href="{{ route('laporan.pdf', ['startDate' => $startDate, 'endDate' => $endDate]) }}" class="btn btn-success btn-sm"><i class="fas fa-download"></i> Laporan Lengkap</a>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Ringkasan Laporan Keuangan</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-sm" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Jumlah Transaksi</th>
                        <th>Jumlah Total Uang</th>
                        <th>Download</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Pengeluaran</td>
                        <td>{{ $jmlPengeluaran }}</td>
                        <td>Rp. {{ number_format($totalPengeluaran, 2, ',', '.') }}</td>
                        <td><button class="btn btn-sm btn-primary"><i class="fas fa-download"></i></button></td>
                    </tr>
                    <tr>
                        <td>Pesanan (Pemasukan)</td>
                        <td>{{ $jmlPemasukan }}</td>
                        <td>Rp. {{ number_format($totalPemasukan, 2, ',', '.') }}</td>
                        <td><button class="btn btn-sm btn-primary"><i class="fas fa-download"></i></button></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Grafik Laba Rugi</h6>
    </div>
    <div class="card-body">
        <div class="chart-pie pt-4 pb-2">
            <canvas id="pieChart"></canvas>
        </div>
        <div class="mt-4 text-center small">
            <span class="mr-2"><i class="fas fa-circle text-success"></i> Laba</span>
            <span class="mr-2"><i class="fas fa-circle text-danger"></i> Rugi</span>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
<script src="{{ asset('vendor/chart.js/Chart.min.js') }}"></script>
<script src="{{ asset('vendor/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('vendor/datatables/dataTables.bootstrap4.min.js') }}"></script>
<script>
$(document).ready(function() {
    $("#startDate").datepicker({
        dateFormat: "dd/mm/yy",
        changeMonth: true,
        changeYear: true,
        onSelect: function(selectedDate) {
            $("#endDate").datepicker("option", "minDate", selectedDate);
        }
    });
    
    $("#endDate").datepicker({
        dateFormat: "dd/mm/yy",
        changeMonth: true,
        changeYear: true,
        onSelect: function(selectedDate) {
            $("#startDate").datepicker("option", "maxDate", selectedDate);
        }
    });
});

function toggleFilterType(type) {
    const tanggalSection = document.getElementById('filterTanggalSection');
    const bulanSection = document.getElementById('filterBulanSection');
    
    if (type === 'tanggal') {
        tanggalSection.style.setProperty('display', 'flex', 'important');
        bulanSection.style.setProperty('display', 'none', 'important');
    } else {
        tanggalSection.style.setProperty('display', 'none', 'important');
        bulanSection.style.setProperty('display', 'flex', 'important');
    }
}

function terapkanFilter() {
    const filterType = document.getElementById('filterType').value;
    if (filterType === 'tanggal') {
        const startDate = document.getElementById('startDate').value;
        const endDate = document.getElementById('endDate').value;
        if (!startDate || !endDate) {
            alert('Silakan pilih rentang tanggal terlebih dahulu.');
            return;
        }
        window.location.href = `?filterType=tanggal&startDate=${startDate}&endDate=${endDate}`;
    } else {
        const startMonth = document.getElementById('startMonth').value;
        const endMonth = document.getElementById('endMonth').value;
        if (!startMonth || !endMonth) {
            alert('Silakan pilih rentang bulan terlebih dahulu.');
            return;
        }
        window.location.href = `?filterType=bulan&startMonth=${startMonth}&endMonth=${endMonth}`;
    }
}

function resetFilter() {
    window.location.href = `?`;
}

var ctx = document.getElementById("pieChart");
var pieChart = new Chart(ctx, {
    type: 'doughnut',
    data: {
        labels: ["Laba", "Rugi"],
        datasets: [{
            data: [{{ $laba }}, {{ $rugi }}],
            backgroundColor: ['#28a745', '#dc3545'],
            hoverBackgroundColor: ['#1e7e34', '#c82333'],
            hoverBorderColor: "rgba(234, 236, 244, 1)",
        }],
    },
    options: {
        maintainAspectRatio: false,
        tooltips: {
            backgroundColor: "rgb(255,255,255)",
            bodyFontColor: "#858796",
            borderColor: '#dddfeb',
            borderWidth: 1,
            xPadding: 15,
            yPadding: 15,
            displayColors: false,
            caretPadding: 10,
            callbacks: {
                label: function(tooltipItem, chart) {
                    var amount = chart['data']['datasets'][0]['data'][tooltipItem['index']];
                    return 'Rp. ' + amount.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                }
            }
        },
        legend: { display: false },
        cutoutPercentage: 80,
    },
});
</script>
@endsection
