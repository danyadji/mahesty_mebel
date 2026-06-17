@extends('layouts.app')

@section('title', 'Riwayat Pesanan')

@section('extra_css')
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .riwayat-container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .breadcrumb {
            margin-bottom: 25px;
            font-size: 0.95rem;
            color: #8A7650;
            font-weight: 500;
        }

        .breadcrumb a {
            color: #8A7650;
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .breadcrumb a:hover {
            color: #6E5034;
            text-decoration: underline;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
            border-bottom: 2px solid #DBCEA5;
            padding-bottom: 20px;
        }

        .page-header h2 {
            font-size: 2.2rem;
            font-weight: 800;
            color: #6E5034;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .page-header h2 i {
            color: #8A7650;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .filter-buttons {
            display: flex;
            gap: 8px;
            background: #fcfbf9;
            padding: 5px;
            border-radius: 10px;
            border: 1px solid rgba(219, 206, 165, 0.4);
        }

        .filter-btn {
            background: transparent;
            border: none;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 700;
            color: #8A7650;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .filter-btn:hover {
            background: #ECE7D1;
            color: #6E5034;
        }

        .filter-btn.active {
            background: linear-gradient(135deg, #8A7650 0%, #6E5034 100%);
            color: white;
            box-shadow: 0 4px 10px rgba(138, 118, 80, 0.25);
        }

        .btn-shop-more {
            background: linear-gradient(135deg, #8A7650 0%, #6E5034 100%);
            color: white;
            padding: 10px 24px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 0.95rem;
            font-weight: 700;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(138, 118, 80, 0.25);
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-shop-more:hover {
            background: linear-gradient(135deg, #6E5034 0%, #4D3724 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(138, 118, 80, 0.4);
            color: white;
        }

        .order-list {
            display: flex;
            flex-direction: column;
            gap: 30px;
        }

        .order-item {
            background: white;
            border-radius: 16px;
            box-shadow: 0 8px 30px rgba(138, 118, 80, 0.06);
            border: 1px solid rgba(219, 206, 165, 0.4);
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .order-item:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 35px rgba(138, 118, 80, 0.12);
        }

        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 18px 25px;
            background: #fcfbf9;
            border-bottom: 1px solid rgba(219, 206, 165, 0.3);
        }

        .order-id {
            font-weight: 800;
            color: #6E5034;
            font-size: 1.05rem;
        }

        .order-date {
            color: #8A7650;
            font-size: 0.95rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-badge.paid {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .status-badge.pending {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeeba;
        }

        .status-badge.processing {
            background: #cfe2ff;
            color: #084298;
            border: 1px solid #b6d4fe;
        }

        .status-badge.failed, .status-badge.expired {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .status-badge.cancelled {
            background: #e2e3e5;
            color: #41464b;
            border: 1px solid #d3d6d8;
        }

        .order-products {
            padding: 25px;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .product-item {
            display: flex;
            align-items: center;
            gap: 20px;
            padding-bottom: 20px;
            border-bottom: 1px dashed rgba(219, 206, 165, 0.3);
        }

        .product-item:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .product-item .img {
            width: 80px;
            height: 80px;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(138, 118, 80, 0.1);
            border: 1px solid rgba(219, 206, 165, 0.3);
        }

        .product-item .img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .product-item .details {
            flex: 1;
        }

        .product-item .title {
            font-weight: 700;
            color: #6E5034;
            font-size: 1.05rem;
            margin-bottom: 6px;
        }

        .product-item .price {
            color: #8A7650;
            font-size: 0.95rem;
            font-weight: 600;
        }

        .order-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 18px 25px;
            background: #fcfbf9;
            border-top: 1px solid rgba(219, 206, 165, 0.3);
        }

        .total {
            font-weight: 800;
            font-size: 1.25rem;
            color: #6E5034;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .total span {
            color: #8A7650;
            font-size: 0.95rem;
            font-weight: 600;
        }

        .actions-group {
            display: flex;
            gap: 12px;
        }

        .btn-action {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 10px 20px;
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.3s ease;
            cursor: pointer;
            border: none;
        }

        .btn-action-primary {
            background: linear-gradient(135deg, #f39c12 0%, #d35400 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(243, 156, 18, 0.2);
        }

        .btn-action-primary:hover {
            background: linear-gradient(135deg, #d35400 0%, #a04000 100%);
            transform: translateY(-2px);
        }

        .btn-action-secondary {
            background: #ECE7D1;
            color: #6E5034;
            border: 1px solid #DBCEA5;
        }

        .btn-action-secondary:hover {
            background: #DBCEA5;
            transform: translateY(-2px);
        }

        .empty-orders {
            text-align: center;
            padding: 60px 20px;
            background: #fcfbf9;
            border-radius: 16px;
            border: 2px dashed #DBCEA5;
            color: #8A7650;
        }

        .empty-orders i {
            font-size: 4rem;
            color: #DBCEA5;
            margin-bottom: 20px;
        }

        .empty-orders p {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 20px;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .page-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 20px;
            }

            .header-actions {
                width: 100%;
                flex-direction: column;
                align-items: stretch;
            }

            .filter-buttons {
                width: 100%;
                overflow-x: auto;
                white-space: nowrap;
                padding: 6px;
            }

            .btn-shop-more {
                text-align: center;
                justify-content: center;
            }

            .order-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }

            .order-footer {
                flex-direction: column;
                align-items: stretch;
                gap: 15px;
            }

            .actions-group {
                flex-direction: column;
            }

            .btn-action {
                justify-content: center;
            }
        }
    </style>
@endsection

@section('content')
    <div class="riwayat-container">
        <div class="breadcrumb">
            <a href="{{ route('home') }}">Home</a> &gt; <span>Riwayat Pesanan</span>
        </div>

        <div class="page-header">
            <h2><i class="fas fa-history"></i> Riwayat Pesanan</h2>
            <div class="header-actions">
                <a href="{{ route('home') }}" class="btn-shop-more">
                    <i class="fas fa-shopping-bag"></i> Belanja Lagi
                </a>
            </div>
        </div>

        <div class="order-list">
            @forelse($orders as $order)
                <div class="order-item">
                    <div class="order-header">
                        <div class="order-id"><i class="fas fa-hashtag"></i> Order #{{ $order->id }}</div>
                        <div class="order-date"><i class="far fa-calendar-alt"></i> {{ $order->created_at->format('d F Y H:i') }}</div>
                        <div class="status-badge {{ $order->payment_status->value }}">
                            @if ($order->payment_status->value == 'paid')
                                Lunas
                            @elseif($order->payment_status->value == 'pending')
                                Menunggu Pembayaran
                            @elseif($order->payment_status->value == 'processing')
                                Diproses
                            @elseif($order->payment_status->value == 'failed')
                                Gagal
                            @elseif($order->payment_status->value == 'expired')
                                Kadaluarsa
                            @else
                                {{ $order->payment_status->label() }}
                            @endif
                        </div>
                    </div>
                    <div class="order-products">
                        @foreach ($order->orderItems as $item)
                            <div class="product-item">
                                <div class="img">
                                    <img src="{{ $item->productItem->image ? asset($item->productItem->image) : 'https://via.placeholder.com/100x100?text=Produk' }}"
                                        alt="{{ $item->productItem->name }}" />
                                </div>
                                <div class="details">
                                    <div class="title">{{ $item->productItem->name }}</div>
                                    @if($item->productItemDetail)
                                        <div style="font-size: 0.85rem; color: #8A7650; margin-bottom: 5px;">
                                            Varian: {{ $item->productItemDetail->name }} {{ $item->productItemDetail->size ? '('.$item->productItemDetail->size.')' : '' }}
                                        </div>
                                    @endif
                                    <div class="price">Rp {{ number_format($item->price, 0, ',', '.') }} x {{ $item->quantity }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="order-footer">
                        <div class="total">
                            <span>Total Pembayaran:</span> Rp {{ number_format($order->total, 0, ',', '.') }}
                        </div>
                        <div class="actions-group">
                            @if ($order->payment_status->value == 'pending')
                                <a class="btn-action btn-action-primary" href="{{ route('checkout.payment', $order->id) }}">
                                    <i class="fas fa-credit-card"></i> Lanjutkan Pembayaran
                                </a>
                            @endif
                            <a class="btn-action btn-action-secondary" href="{{ route('orders.show', $order->id) }}">
                                <i class="fas fa-info-circle"></i> Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="empty-orders">
                    <i class="fas fa-box-open"></i>
                    <p>Anda belum memiliki riwayat transaksi.</p>
                    <a href="{{ route('home') }}" class="btn-shop-more">
                        <i class="fas fa-shopping-cart"></i> Mulai Belanja
                    </a>
                </div>
            @endforelse
        </div>
    </div>
@endsection


