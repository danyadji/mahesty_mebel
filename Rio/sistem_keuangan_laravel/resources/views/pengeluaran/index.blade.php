@extends('layouts.app')

@section('title', 'Pengeluaran')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <button class="btn btn-success btn-sm" data-toggle="modal" data-target="#tambahPengeluaranModal">
        <i class="fas fa-plus"></i> Tambah Pengeluaran
    </button>
</div>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

@if($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="row">
    <div class="col-xl-12">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Transaksi Pengeluaran</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover table-sm" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>ID Pengeluaran</th>
                                <th>Tanggal</th>
                                <th>Jumlah</th>
                                <th>Tujuan</th>
                                <th>Detail</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th>ID Pengeluaran</th>
                                <th>Tanggal</th>
                                <th>Jumlah</th>
                                <th>Tujuan</th>
                                <th>Detail</th>
                                <th>Aksi</th>
                            </tr>
                        </tfoot>
                        <tbody>
                            @foreach($pengeluaran as $p)
                            <tr>
                                <td>{{ $p->id_pengeluaran }}</td>
                                <td>{{ \Carbon\Carbon::parse($p->tgl_pengeluaran)->format('Y-m-d') }}</td>
                                <td>Rp. {{ number_format($p->jumlah, 0, ',', '.') }}</td>
                                <td>{{ $p->sumber ? $p->sumber->nama : '-' }}</td>
                                <td>
                                    @if($p->details->isNotEmpty())
                                        @php $detail = $p->details->first(); @endphp
                                        @if($p->sumber && $p->sumber->nama === 'Gaji')
                                            <small><strong>{{ $detail->nama_penerima }}</strong> (Kehadiran: {{ $detail->kehadiran }}, Bon: {{ $detail->bon === 'Y' ? 'Ya' : 'Tidak' }})</small>
                                        @elseif($p->sumber && $p->sumber->nama === 'Bahan baku')
                                            <small><strong>{{ $detail->nama_bahan }}</strong> ({{ $detail->ukuran }}, {{ $detail->jumlah_item }}x, Qty: {{ $detail->jumlah_item }})</small>
                                        @elseif($p->sumber && $p->sumber->nama === 'Operasional')
                                            <small><strong>{{ $detail->keperluan }}</strong></small>
                                            @if($detail->keterangan)
                                                <br><small>{{ \Illuminate\Support\Str::limit($detail->keterangan, 30) }}</small>
                                            @endif
                                        @elseif($p->sumber && $p->sumber->nama === 'Uang darurat')
                                            <small><strong>{{ \Illuminate\Support\Str::limit($detail->keterangan, 50) }}</strong></small>
                                        @endif
                                    @endif
                                </td>
                                <td>
                                    <button class="btn btn-info btn-sm mb-1" title="Detail" onclick="showDetail({{ $p->id_pengeluaran }})">
                                        <i class="fas fa-list"></i> Detail
                                    </button>
                                    <button class="btn btn-primary btn-sm mb-1" title="Edit" onclick="editPengeluaran({{ $p->id_pengeluaran }})">
                                        <i class="fas fa-edit"></i> Edit
                                    </button>
                                    <form method="POST" action="{{ route('pengeluaran.delete', $p->id_pengeluaran) }}" style="display: inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus transaksi pengeluaran ini?')">
                                        @csrf
                                        <button type="submit" class="btn btn-danger btn-sm mb-1" title="Hapus">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Pengeluaran -->
<div class="modal fade" id="tambahPengeluaranModal" tabindex="-1" role="dialog" aria-labelledby="tambahPengeluaranModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="tambahPengeluaranModalLabel">Tambah Pengeluaran</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form method="POST" action="{{ route('pengeluaran.store') }}">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="tgl_pengeluaran">Tanggal</label>
                                <input type="date" class="form-control" id="tgl_pengeluaran" name="tgl_pengeluaran" value="{{ date('Y-m-d') }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="id_sumber">Tujuan</label>
                                <select class="form-control" id="id_sumber" name="id_sumber" required onchange="tampilkanDetail(this.value)">
                                    <option value="">-- Pilih Tujuan --</option>
                                    @foreach($sumber as $s)
                                    <option value="{{ $s->id_sumber }}" data-nama="{{ $s->nama }}">{{ $s->nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div id="detail-pengeluaran" style="display: none;">
                        <hr>
                        <h6 class="font-weight-bold mb-3">Detail Pengeluaran</h6>
                        
                        <!-- Detail Gaji -->
                        <div id="detail-gaji" class="detail-section" style="display: none;">
                            <div class="form-group">
                                <label for="nama_penerima">Nama Karyawan</label>
                                <input type="text" class="form-control" id="nama_penerima" name="nama_penerima" placeholder="Nama Lengkap">
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="kehadiran">Kehadiran</label>
                                        <input type="number" class="form-control" id="kehadiran" name="kehadiran" placeholder="Jumlah Hari">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="bon">Bon</label>
                                        <select class="form-control" id="bon" name="bon">
                                            <option value="T">Tidak</option>
                                            <option value="Y">Ya</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="jumlah">Total Gaji</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Rp.</span>
                                            </div>
                                            <input type="number" class="form-control" id="jumlah" name="jumlah" placeholder="0">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Detail Bahan Baku -->
                        <div id="detail-bahan-baku" class="detail-section" style="display: none;">
                            <div class="form-group">
                                <label for="nama_bahan">Nama Bahan</label>
                                <input type="text" class="form-control" id="nama_bahan" name="nama_bahan" placeholder="Contoh: Kayu, Cat, dll">
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="ukuran">Ukuran</label>
                                        <input type="text" class="form-control" id="ukuran" name="ukuran" placeholder="Contoh: 2m, 1 Liter">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="harga_satuan">Harga Satuan</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Rp.</span>
                                            </div>
                                            <input type="number" class="form-control" id="harga_satuan" name="harga_satuan" placeholder="0">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="jumlah_item">Jumlah (Qty)</label>
                                        <input type="number" class="form-control" id="jumlah_item" name="jumlah_item" value="1">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="jumlah">Total Harga</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Rp.</span>
                                    </div>
                                    <input type="number" class="form-control" id="jumlah-bahan" name="jumlah" placeholder="0" readonly>
                                </div>
                            </div>
                        </div>

                        <!-- Detail Operasional -->
                        <div id="detail-operasional" class="detail-section" style="display: none;">
                            <div class="form-group">
                                <label for="keperluan">Keperluan</label>
                                <input type="text" class="form-control" id="keperluan" name="keperluan" placeholder="Contoh: Sewa Pick up, Bensin">
                            </div>
                            <div class="form-group">
                                <label for="jumlah">Biaya</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Rp.</span>
                                    </div>
                                    <input type="number" class="form-control" id="jumlah-operasional" name="jumlah" placeholder="0">
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="keterangan">Keterangan</label>
                                <textarea class="form-control" id="keterangan-operasional" name="keterangan" rows="2"></textarea>
                            </div>
                        </div>

                        <!-- Detail Uang Darurat -->
                        <div id="detail-uang-darurat" class="detail-section" style="display: none;">
                            <div class="form-group">
                                <label for="jumlah">Jumlah</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Rp.</span>
                                    </div>
                                    <input type="number" class="form-control" id="jumlah-darurat" name="jumlah" placeholder="0">
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="keterangan">Keterangan</label>
                                <textarea class="form-control" id="keterangan-darurat" name="keterangan" rows="3"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Keluar</button>
                    <button type="submit" class="btn btn-success">Tambah</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Pengeluaran -->
<div class="modal fade" id="editPengeluaranModal" tabindex="-1" role="dialog" aria-labelledby="editPengeluaranModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editPengeluaranModalLabel">Edit Pengeluaran</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="formEditPengeluaran" method="POST" action="">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="edit_tgl_pengeluaran">Tanggal</label>
                                <input type="date" class="form-control" id="edit_tgl_pengeluaran" name="tgl_pengeluaran" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="edit_id_sumber">Tujuan</label>
                                <select class="form-control" id="edit_id_sumber" name="id_sumber" required onchange="tampilkanEditDetail(this.value)">
                                    <option value="">-- Pilih Tujuan --</option>
                                    @foreach($sumber as $s)
                                    <option value="{{ $s->id_sumber }}" data-nama="{{ $s->nama }}">{{ $s->nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div id="edit-detail-pengeluaran" style="display: none;">
                        <hr>
                        <h6 class="font-weight-bold mb-3">Detail Pengeluaran</h6>
                        
                        <!-- Detail Gaji -->
                        <div id="edit-detail-gaji" class="edit-detail-section" style="display: none;">
                            <div class="form-group">
                                <label for="edit_nama_penerima">Nama Karyawan</label>
                                <input type="text" class="form-control" id="edit_nama_penerima" name="nama_penerima" placeholder="Nama Lengkap">
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="edit_kehadiran">Kehadiran</label>
                                        <input type="number" class="form-control" id="edit_kehadiran" name="kehadiran" placeholder="Jumlah Hari">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="edit_bon">Bon</label>
                                        <select class="form-control" id="edit_bon" name="bon">
                                            <option value="T">Tidak</option>
                                            <option value="Y">Ya</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="edit_jumlah_gaji">Total Gaji</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Rp.</span>
                                            </div>
                                            <input type="number" class="form-control" id="edit_jumlah_gaji" name="jumlah" placeholder="0">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Detail Bahan Baku -->
                        <div id="edit-detail-bahan-baku" class="edit-detail-section" style="display: none;">
                            <div class="form-group">
                                <label for="edit_nama_bahan">Nama Bahan</label>
                                <input type="text" class="form-control" id="edit_nama_bahan" name="nama_bahan" placeholder="Contoh: Kayu, Cat, dll">
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="edit_ukuran">Ukuran</label>
                                        <input type="text" class="form-control" id="edit_ukuran" name="ukuran" placeholder="Contoh: 2m, 1 Liter">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="edit_harga_satuan">Harga Satuan</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Rp.</span>
                                            </div>
                                            <input type="number" class="form-control" id="edit_harga_satuan" name="harga_satuan" placeholder="0">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="edit_jumlah_item">Jumlah (Qty)</label>
                                        <input type="number" class="form-control" id="edit_jumlah_item" name="jumlah_item" value="1">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="edit_jumlah_bahan">Total Harga</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Rp.</span>
                                    </div>
                                    <input type="number" class="form-control" id="edit_jumlah_bahan" name="jumlah" placeholder="0" readonly>
                                </div>
                            </div>
                        </div>

                        <!-- Detail Operasional -->
                        <div id="edit-detail-operasional" class="edit-detail-section" style="display: none;">
                            <div class="form-group">
                                <label for="edit_keperluan">Keperluan</label>
                                <input type="text" class="form-control" id="edit_keperluan" name="keperluan" placeholder="Contoh: Sewa Pick up, Bensin">
                            </div>
                            <div class="form-group">
                                <label for="edit_jumlah_operasional">Biaya</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Rp.</span>
                                    </div>
                                    <input type="number" class="form-control" id="edit_jumlah_operasional" name="jumlah" placeholder="0">
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="edit_keterangan_operasional">Keterangan</label>
                                <textarea class="form-control" id="edit_keterangan_operasional" name="keterangan" rows="2"></textarea>
                            </div>
                        </div>

                        <!-- Detail Uang Darurat -->
                        <div id="edit-detail-uang-darurat" class="edit-detail-section" style="display: none;">
                            <div class="form-group">
                                <label for="edit_jumlah_darurat">Jumlah</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Rp.</span>
                                    </div>
                                    <input type="number" class="form-control" id="edit_jumlah_darurat" name="jumlah" placeholder="0">
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="edit_keterangan_darurat">Keterangan</label>
                                <textarea class="form-control" id="edit_keterangan_darurat" name="keterangan" rows="3"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Keluar</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Detail Pengeluaran -->
<div class="modal fade" id="detailPengeluaranModal" tabindex="-1" role="dialog" aria-labelledby="detailPengeluaranModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="detailPengeluaranModalLabel">Detail Pengeluaran: <span id="detailTujuan"></span></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="table-responsive mb-4">
                    <table class="table table-bordered table-striped table-sm" id="detailTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Nama Bahan</th>
                                <th>Ukuran</th>
                                <th>Harga</th>
                                <th>Total</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="detailTableBody">
                        </tbody>
                    </table>
                </div>
                <hr>
                <h6 class="font-weight-bold mb-3" id="formTitle">Tambah Detail</h6>
                <form id="formDetail" method="POST">
                    @csrf
                    <div class="form-row align-items-end">
                        <div class="col">
                            <div class="form-group">
                                <input type="text" class="form-control" id="detailNamaBahan" name="nama_bahan" placeholder="Bahan" required>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group">
                                <input type="text" class="form-control" id="detailUkuran" name="ukuran" placeholder="Ukuran" required>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Rp.</span>
                                    </div>
                                    <input type="number" class="form-control" id="detailHargaSatuan" name="harga_satuan" placeholder="Harga" required>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group">
                                <input type="number" class="form-control" id="detailJumlahItem" name="jumlah_item" value="1" placeholder="Qty" required>
                            </div>
                        </div>
                        <div class="col-auto">
                            <button type="submit" class="btn btn-success" id="btnSubmitDetail">Tambah</button>
                            <button type="button" class="btn btn-secondary d-none" id="btnCancelEdit" onclick="cancelEdit()">Batal</button>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Keluar</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="{{ asset('vendor/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('vendor/datatables/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('js/demo/datatables-demo.js') }}"></script>
<script>
let currentPengeluaranId = null;
let editingDetailId = null;

function tampilkanDetail(idSumber) {
    const detailContainer = document.getElementById('detail-pengeluaran');
    const detailSections = document.querySelectorAll('.detail-section');
    
    // Nonaktifkan semua input di section detail terlebih dahulu
    detailSections.forEach(section => {
        section.style.display = 'none';
        section.querySelectorAll('input, select, textarea').forEach(input => {
            input.disabled = true;
        });
    });
    
    if (idSumber) {
        detailContainer.style.display = 'block';
        
        const selectedOption = document.querySelector('#id_sumber option:checked');
        const namaSumber = selectedOption.getAttribute('data-nama');
        
        let activeSection = null;
        
        if (namaSumber === 'Gaji') {
            activeSection = document.getElementById('detail-gaji');
        } else if (namaSumber === 'Bahan baku') {
            activeSection = document.getElementById('detail-bahan-baku');
            
            // Hitung total harga untuk bahan baku
            const hargaSatuan = document.getElementById('harga_satuan');
            const jumlahItem = document.getElementById('jumlah_item');
            const totalHarga = document.getElementById('jumlah-bahan');
            
            function hitungTotal() {
                const hs = parseInt(hargaSatuan.value) || 0;
                const ji = parseInt(jumlahItem.value) || 0;
                totalHarga.value = hs * ji;
            }
            
            hargaSatuan.addEventListener('input', hitungTotal);
            jumlahItem.addEventListener('input', hitungTotal);
        } else if (namaSumber === 'Operasional') {
            activeSection = document.getElementById('detail-operasional');
        } else if (namaSumber === 'Uang darurat') {
            activeSection = document.getElementById('detail-uang-darurat');
        }
        
        if (activeSection) {
            activeSection.style.display = 'block';
            // Aktifkan input hanya untuk section yang aktif
            activeSection.querySelectorAll('input, select, textarea').forEach(input => {
                input.disabled = false;
            });
        }
    } else {
        detailContainer.style.display = 'none';
    }
}

// Jalankan saat pertama kali halaman dimuat untuk memastikan semua input detail tidak aktif
$(document).ready(function() {
    tampilkanDetail(document.getElementById('id_sumber').value);
});

function showDetail(id) {
    currentPengeluaranId = id;
    cancelEdit();
    
    fetch(`/pengeluaran/${id}`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('detailTujuan').textContent = data.sumber.nama;
            
            const tbody = document.getElementById('detailTableBody');
            tbody.innerHTML = '';
            
            if (data.details.length > 0) {
                data.details.forEach(detail => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td>${detail.nama_bahan || '-'}</td>
                        <td>${detail.ukuran || '-'}</td>
                        <td>Rp. ${formatNumber(detail.harga_satuan || 0)}</td>
                        <td>Rp. ${formatNumber(detail.total_harga || 0)}</td>
                        <td>
                            <button class="btn btn-sm btn-warning" title="Edit" onclick="editDetail(${JSON.stringify(detail).replace(/"/g, '&quot;')})">
                                <i class="fas fa-edit"></i>
                            </button>
                            <form method="POST" action="/pengeluaran/${id}/detail/${detail.id_pengeluaran_detail}/delete" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus detail ini?')">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    `;
                    tbody.appendChild(row);
                });
            }
            
            document.getElementById('formDetail').action = `/pengeluaran/${id}/detail`;
            
            $('#detailPengeluaranModal').modal('show');
        });
}

function editDetail(detail) {
    editingDetailId = detail.id_pengeluaran_detail;
    document.getElementById('formTitle').textContent = 'Edit Detail';
    document.getElementById('btnSubmitDetail').textContent = 'Simpan';
    document.getElementById('btnCancelEdit').classList.remove('d-none');
    
    document.getElementById('detailNamaBahan').value = detail.nama_bahan;
    document.getElementById('detailUkuran').value = detail.ukuran;
    document.getElementById('detailHargaSatuan').value = detail.harga_satuan;
    document.getElementById('detailJumlahItem').value = detail.jumlah_item;
    
    document.getElementById('formDetail').action = `/pengeluaran/${currentPengeluaranId}/detail/${detail.id_pengeluaran_detail}`;
}

function cancelEdit() {
    editingDetailId = null;
    document.getElementById('formTitle').textContent = 'Tambah Detail';
    document.getElementById('btnSubmitDetail').textContent = 'Tambah';
    document.getElementById('btnCancelEdit').classList.add('d-none');
    
    document.getElementById('formDetail').reset();
    document.getElementById('detailJumlahItem').value = 1;
    document.getElementById('formDetail').action = `/pengeluaran/${currentPengeluaranId}/detail`;
}

function formatNumber(num) {
    return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}

function tampilkanEditDetail(idSumber, namaSumber = null) {
    const detailContainer = document.getElementById('edit-detail-pengeluaran');
    const detailSections = document.querySelectorAll('.edit-detail-section');
    
    // Nonaktifkan semua input di section detail terlebih dahulu
    detailSections.forEach(section => {
        section.style.display = 'none';
        section.querySelectorAll('input, select, textarea').forEach(input => {
            input.disabled = true;
        });
    });
    
    if (idSumber) {
        detailContainer.style.display = 'block';
        
        if (!namaSumber) {
            const selectedOption = document.querySelector('#edit_id_sumber option:checked');
            namaSumber = selectedOption.getAttribute('data-nama');
        }
        
        let activeSection = null;
        
        if (namaSumber === 'Gaji') {
            activeSection = document.getElementById('edit-detail-gaji');
        } else if (namaSumber === 'Bahan baku') {
            activeSection = document.getElementById('edit-detail-bahan-baku');
            
            // Hitung total harga untuk bahan baku
            const hargaSatuan = document.getElementById('edit_harga_satuan');
            const jumlahItem = document.getElementById('edit_jumlah_item');
            const totalHarga = document.getElementById('edit_jumlah_bahan');
            
            function hitungTotal() {
                const hs = parseInt(hargaSatuan.value) || 0;
                const ji = parseInt(jumlahItem.value) || 0;
                totalHarga.value = hs * ji;
            }
            
            hargaSatuan.addEventListener('input', hitungTotal);
            jumlahItem.addEventListener('input', hitungTotal);
        } else if (namaSumber === 'Operasional') {
            activeSection = document.getElementById('edit-detail-operasional');
        } else if (namaSumber === 'Uang darurat') {
            activeSection = document.getElementById('edit-detail-uang-darurat');
        }
        
        if (activeSection) {
            activeSection.style.display = 'block';
            // Aktifkan input hanya untuk section yang aktif
            activeSection.querySelectorAll('input, select, textarea').forEach(input => {
                input.disabled = false;
            });
        }
    } else {
        detailContainer.style.display = 'none';
    }
}

function editPengeluaran(id) {
    fetch(`/pengeluaran/${id}`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('formEditPengeluaran').action = `/pengeluaran/${id}/update`;
            
            // Set tanggal_pengeluaran (tgl_pengeluaran)
            const dateVal = data.tanggal_pengeluaran ? data.tanggal_pengeluaran.split(' ')[0] : '';
            document.getElementById('edit_tgl_pengeluaran').value = dateVal;
            document.getElementById('edit_id_sumber').value = data.id_sumber;
            
            // Tampilkan section detail
            tampilkanEditDetail(data.id_sumber, data.sumber.nama);
            
            // Isi form detail
            if (data.details && data.details.length > 0) {
                const detail = data.details[0];
                if (data.sumber.nama === 'Gaji') {
                    document.getElementById('edit_nama_penerima').value = detail.nama_penerima;
                    document.getElementById('edit_kehadiran').value = detail.kehadiran !== undefined ? detail.kehadiran : detail.Kehadiran;
                    document.getElementById('edit_bon').value = (detail.bon !== undefined ? detail.bon : detail.Bon) || 'T';
                    document.getElementById('edit_jumlah_gaji').value = data.Jumlah;
                } else if (data.sumber.nama === 'Bahan baku') {
                    document.getElementById('edit_nama_bahan').value = detail.nama_bahan;
                    document.getElementById('edit_ukuran').value = detail.ukuran || '';
                    document.getElementById('edit_harga_satuan').value = detail.harga_satuan || 0;
                    document.getElementById('edit_jumlah_item').value = detail.jumlah_item || 1;
                    document.getElementById('edit_jumlah_bahan').value = data.Jumlah;
                } else if (data.sumber.nama === 'Operasional') {
                    document.getElementById('edit_keperluan').value = detail.keperluan !== undefined ? detail.keperluan : detail.nama_bahan; // keperluan di-map ke nama_bahan
                    document.getElementById('edit_jumlah_operasional').value = data.Jumlah;
                    document.getElementById('edit_keterangan_operasional').value = detail.keterangan !== undefined ? detail.keterangan : detail.nama_penerima; // keterangan di-map ke nama_penerima
                } else if (data.sumber.nama === 'Uang darurat') {
                    document.getElementById('edit_jumlah_darurat').value = data.Jumlah;
                    document.getElementById('edit_keterangan_darurat').value = detail.keterangan !== undefined ? detail.keterangan : detail.nama_penerima; // keterangan di-map ke nama_penerima
                }
            }
            
            $('#editPengeluaranModal').modal('show');
        });
}
</script>
@endsection
