@extends('layouts.app')

@section('title', 'Detail Pesanan')

@section('extra_css')
    <!-- FontAwesome for Premium Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .invoice-container {
            max-width: 850px;
            margin: 40px auto;
            padding: 40px;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(138, 118, 80, 0.08);
            border: 1px solid rgba(219, 206, 165, 0.4);
            position: relative;
        }

        .invoice-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 35px;
            padding-bottom: 25px;
            border-bottom: 2px solid #DBCEA5;
        }

        .invoice-title {
            font-size: 2.2rem;
            font-weight: 800;
            color: #6E5034;
            letter-spacing: 0.5px;
        }

        .invoice-subtitle {
            color: #8A7650;
            font-weight: 600;
            font-size: 1.1rem;
            margin-top: 5px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .invoice-meta {
            text-align: right;
        }

        .invoice-meta-item {
            margin-bottom: 6px;
            color: #8A7650;
            font-size: 0.95rem;
            font-weight: 500;
        }

        .invoice-meta-value {
            font-weight: 700;
            color: #6E5034;
        }

        .grid-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            margin-bottom: 35px;
        }

        .info-card {
            background: #fcfbf9;
            border: 1px solid rgba(219, 206, 165, 0.3);
            border-radius: 12px;
            padding: 22px;
        }

        .info-card-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: #6E5034;
            margin-bottom: 15px;
            border-bottom: 1.5px solid #DBCEA5;
            padding-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .info-card-title i {
            color: #8A7650;
        }

        .info-card p {
            margin-bottom: 10px;
            font-size: 0.95rem;
            color: #555;
            line-height: 1.5;
        }

        .info-card p:last-child {
            margin-bottom: 0;
        }

        .info-card strong {
            color: #8A7650;
            font-weight: 600;
            display: inline-block;
            width: 110px;
        }

        .invoice-section-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: #6E5034;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .invoice-section-title i {
            color: #8A7650;
        }

        .invoice-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
            border-radius: 10px;
            overflow: hidden;
            border: 1px solid rgba(219, 206, 165, 0.3);
        }

        .invoice-table th {
            background: #ECE7D1;
            font-weight: 700;
            color: #6E5034;
            padding: 14px 16px;
            text-align: left;
            font-size: 0.95rem;
        }

        .invoice-table td {
            padding: 14px 16px;
            color: #444;
            border-bottom: 1px solid rgba(219, 206, 165, 0.2);
            font-size: 0.95rem;
        }

        .invoice-table tr:last-child td {
            border-bottom: none;
        }

        .text-right {
            text-align: right !important;
        }

        .invoice-summary {
            background: linear-gradient(135deg, #fcfbf9 0%, #f5f2e9 100%);
            padding: 22px;
            border-radius: 12px;
            border: 1px solid rgba(219, 206, 165, 0.3);
            margin-bottom: 35px;
            max-width: 450px;
            margin-left: auto;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            font-size: 0.95rem;
        }

        .summary-row:last-child {
            margin-bottom: 0;
        }

        .summary-label {
            color: #8A7650;
            font-weight: 600;
        }

        .summary-value {
            font-weight: 700;
            color: #6E5034;
        }

        .summary-total {
            font-size: 1.35rem;
            font-weight: 800;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 2px dashed #DBCEA5;
            color: #8A7650;
        }

        .summary-total .summary-label {
            color: #6E5034;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeeba;
        }

        .status-paid {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .status-processing {
            background: #cfe2ff;
            color: #084298;
            border: 1px solid #b6d4fe;
        }

        .status-completed {
            background: #d1e7dd;
            color: #0f5132;
            border: 1px solid #badbcc;
        }

        .status-failed, .status-expired {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .status-cancelled {
            background: #e2e3e5;
            color: #41464b;
            border: 1px solid #d3d6d8;
        }

        .invoice-actions {
            margin-top: 40px;
            display: flex;
            justify-content: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 28px;
            border-radius: 10px;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.3s ease;
            cursor: pointer;
            font-size: 0.95rem;
            border: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, #8A7650 0%, #6E5034 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(138, 118, 80, 0.3);
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #6E5034 0%, #4D3724 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(138, 118, 80, 0.45);
        }

        .btn-secondary {
            background: #ffffff;
            color: #8A7650;
            border: 2px solid #8A7650;
        }

        .btn-secondary:hover {
            background: #8A7650;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(138, 118, 80, 0.15);
        }

        .btn-print {
            background: #ECE7D1;
            color: #6E5034;
            border: 2px solid #DBCEA5;
        }

        .btn-print:hover {
            background: #DBCEA5;
            transform: translateY(-2px);
        }

        /* Print CSS styles */
        @media print {
            body {
                background: white;
                color: black;
            }

            .app-header, .footer, .invoice-actions, .btn-print {
                display: none !important;
            }

            .invoice-container {
                box-shadow: none !important;
                border: none !important;
                padding: 0 !important;
                margin: 0 !important;
                max-width: 100% !important;
            }

            .info-card {
                border: 1px solid #000 !important;
                background: white !important;
            }

            .invoice-table {
                border: 1px solid #000 !important;
            }

            .invoice-table th {
                background: #f0f0f0 !important;
                border-bottom: 1px solid #000 !important;
            }

            .invoice-table td {
                border-bottom: 1px solid #ccc !important;
            }

            .invoice-summary {
                border: 1px solid #000 !important;
                background: white !important;
            }
        }
    </style>
@endsection

@section('content')
    <div class="invoice-container">
        <div class="invoice-header">
            <div>
                <h1 class="invoice-title"><i class="fas fa-file-invoice-dollar"></i> Nota Belanja</h1>
                <p class="invoice-subtitle">Mahesty Mebel</p>
            </div>
            <div class="invoice-meta">
                <div class="invoice-meta-item">
                    <span>ID Pesanan:</span> <span class="invoice-meta-value">#{{ $order->id }}</span>
                </div>
                <div class="invoice-meta-item">
                    <span>Tanggal:</span> <span
                        class="invoice-meta-value">{{ $order->created_at->format('d/m/Y H:i') }}</span>
                </div>
                <div class="invoice-meta-item">
                    <span>Status:</span>
                    <span class="status-badge status-{{ $order->payment_status->color() }}" id="statusBadge"
                        data-payment-status="{{ $order->payment_status->value }}">
                        @if ($order->payment_status->value == 'paid')
                            Lunas
                        @elseif($order->payment_status->value == 'pending')
                            Menunggu Pembayaran
                        @elseif($order->payment_status->value == 'failed')
                            Gagal
                        @elseif($order->payment_status->value == 'expired')
                            Kadaluarsa
                        @else
                            {{ $order->payment_status->label() }}
                        @endif
                    </span>
                </div>
            </div>
        </div>

        <div class="grid-info">
            <div class="info-card">
                <div class="info-card-title"><i class="fas fa-user"></i> Informasi Pelanggan</div>
                <p><strong>Nama:</strong> {{ $order->user->name }}</p>
                <p><strong>Email:</strong> {{ $order->user->email }}</p>
                @if ($order->address)
                    <p><strong>Alamat:</strong> {{ $order->address }}</p>
                @endif
                @if ($order->phone)
                    <p><strong>No Telepon:</strong> {{ $order->phone }}</p>
                @endif
            </div>

            <div class="info-card">
                <div class="info-card-title"><i class="fas fa-wallet"></i> Informasi Pembayaran</div>
                <p><strong>Metode:</strong> {{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}</p>
                @if ($order->transaction_id)
                    <p><strong>ID Transaksi:</strong> {{ $order->transaction_id }}</p>
                @endif
                <p><strong>Status:</strong>
                    <span class="status-badge status-{{ $order->payment_status->color() }}" id="paymentStatusBadge"
                        data-payment-status="{{ $order->payment_status->value }}" style="padding: 2px 10px; font-size: 0.75rem;">
                        @if ($order->payment_status->value == 'paid')
                            Lunas
                        @elseif($order->payment_status->value == 'pending')
                            Menunggu Pembayaran
                        @elseif($order->payment_status->value == 'failed')
                            Gagal
                        @elseif($order->payment_status->value == 'expired')
                            Kadaluarsa
                        @else
                            {{ $order->payment_status->label() }}
                        @endif
                    </span>
                </p>
            </div>
        </div>

        <div class="invoice-section">
            <h2 class="invoice-section-title"><i class="fas fa-couch"></i> Detail Produk</h2>
            <table class="invoice-table">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th class="text-right">Harga</th>
                        <th class="text-right">Qty</th>
                        <th class="text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($order->orderItems as $item)
                        <tr>
                            <td>
                                <strong>{{ $item->productItem->name }}</strong>
                                @if($item->productItemDetail)
                                    <span style="display: block; font-size: 0.85rem; color: #8A7650; margin-top: 4px;">
                                        Varian: {{ $item->productItemDetail->name }} {{ $item->productItemDetail->size ? '('.$item->productItemDetail->size.')' : '' }}
                                    </span>
                                @endif
                            </td>
                            <td class="text-right">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                            <td class="text-right">{{ $item->quantity }}</td>
                            <td class="text-right">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="invoice-summary">
            <div class="summary-row">
                <span class="summary-label">Subtotal:</span>
                <span class="summary-value">Rp
                    {{ number_format($order->orderItems->sum(function ($item) {return $item->price * $item->quantity;}),0,',','.') }}</span>
            </div>
            <div class="summary-row summary-total">
                <span class="summary-label">Total Pembayaran:</span>
                <span class="summary-value">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="invoice-actions">
            @if ($order->payment_status->value == 'pending')
                <a href="{{ route('checkout.payment', $order->id) }}" class="btn btn-primary"><i class="fas fa-credit-card"></i> Lanjutkan Pembayaran</a>
            @endif
            <a href="javascript:window.print()" class="btn btn-print"><i class="fas fa-print"></i> Cetak Nota</a>
            <a href="{{ route('riwayat') }}" class="btn btn-secondary"><i class="fas fa-history"></i> Kembali ke Riwayat</a>
        </div>
    </div>

    <script>
        const orderId = {{ $order->id }};
        const checkPaymentUrl = `/api/orders/${orderId}/check-payment-status`;

        // Function untuk check status dan update halaman
        async function checkAndUpdateStatus() {
            try {
                const response = await fetch(checkPaymentUrl);
                const data = await response.json();

                console.log('Payment status check:', data);

                if (data.payment_status === 'paid') {
                    // Jika pembayaran sudah berhasil, reload halaman
                    setTimeout(() => {
                        location.reload();
                    }, 500);
                }
            } catch (err) {
                console.error('Check status error:', err);
            }
        }

        // Auto-refresh setiap 5 detik jika status masih pending
        @if ($order->payment_status->value == 'pending')
            let autoRefreshCount = 0;
            const autoRefreshInterval = setInterval(() => {
                checkAndUpdateStatus();
                autoRefreshCount++;

                // Stop auto-refresh setelah 12 kali (60 detik)
                if (autoRefreshCount >= 12) {
                    clearInterval(autoRefreshInterval);
                    console.log('Auto-refresh stopped after 60 seconds');
                }
            }, 5000);

            // Manual refresh button
            const refreshBtn = document.getElementById('refreshBtn');
            if (refreshBtn) {
                refreshBtn.addEventListener('click', () => {
                    checkAndUpdateStatus();
                });
            }
        @endif
    </script>
@endsection
