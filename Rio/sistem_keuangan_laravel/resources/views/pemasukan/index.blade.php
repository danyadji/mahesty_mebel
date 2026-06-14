@extends('layouts.app')

@section('title', 'Pesanan (Pemasukan)')

@section('content')
<div class="mb-4"></div>
<div class="row">
    <div class="col-xl-12">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Data Pesanan (Pemasukan)</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover table-sm" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>ID Pesanan</th>
                                <th>Tanggal</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Payment Status</th>
                                <th>Payment Method</th>
                                <th>Nota</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th>ID Pesanan</th>
                                <th>Tanggal</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Payment Status</th>
                                <th>Payment Method</th>
                                <th>Nota</th>
                            </tr>
                        </tfoot>
                        <tbody>
                            @foreach($pesanan as $p)
                            <tr>
                                <td>{{ $p->id_pesanan }}</td>
                                <td>{{ $p->created_at }}</td>
                                <td>Rp. {{ number_format($p->total, 0, ',', '.') }}</td>
                                <td>
                                    <span class="badge badge-{{ $p->status == 'selesai' ? 'success' : ($p->status == 'diproses' ? 'warning' : 'secondary') }}">
                                        {{ $p->status }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge badge-{{ $p->payment_status == 'settlement' ? 'success' : 'secondary' }}">
                                        {{ $p->payment_status }}
                                    </span>
                                </td>
                                <td>{{ $p->payment_method }}</td>
                                <td>
                                    @if(!empty($p->file_nota))
                                        <a href="{{ asset('uploads/nota/' . $p->file_nota) }}" target="_blank" class="btn btn-sm btn-outline-primary" title="Lihat Nota">
                                            <i class="fa fa-file-image"></i> Lihat
                                        </a>
                                    @else
                                        <span class="badge badge-light">Tidak ada file</span>
                                    @endif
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
@endsection

@section('scripts')
<script src="{{ asset('vendor/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('vendor/datatables/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('js/demo/datatables-demo.js') }}"></script>
@endsection
