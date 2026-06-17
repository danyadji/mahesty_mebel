@extends('layouts.app')

@section('title', 'Checkout')

@section('extra_css')
    <!-- FontAwesome for Premium Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .checkout-container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .checkout-header {
            text-align: center;
            margin-bottom: 40px;
            position: relative;
        }

        .checkout-header h1 {
            font-size: 2.5rem;
            font-weight: 800;
            color: #6E5034;
            margin-bottom: 10px;
            letter-spacing: 0.5px;
        }

        .checkout-header p {
            color: #8A7650;
            font-size: 1.1rem;
            font-weight: 500;
        }

        .checkout-header::after {
            content: '';
            display: block;
            width: 60px;
            height: 3px;
            background: #8A7650;
            margin: 15px auto 0;
            border-radius: 2px;
        }

        .checkout-content {
            display: flex;
            flex-direction: column;
            gap: 30px;
            max-width: 800px;
            margin: 0 auto;
        }

        .checkout-form,
        .order-summary {
            background: #fff;
            padding: 35px;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(138, 118, 80, 0.08);
            border: 1px solid rgba(219, 206, 165, 0.4);
        }

        .form-section {
            margin-bottom: 35px;
        }

        .form-section:last-child {
            margin-bottom: 0;
        }

        .form-section-title {
            font-size: 1.4rem;
            font-weight: 700;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #DBCEA5;
            color: #6E5034;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .form-section-title i {
            color: #8A7650;
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-group label {
            display: block;
            font-weight: 700;
            margin-bottom: 8px;
            color: #8A7650;
            font-size: 0.95rem;
        }

        .input-icon-wrapper {
            position: relative;
        }

        .input-icon-wrapper i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #8A7650;
            font-size: 1.1rem;
        }

        .form-group input {
            width: 100%;
            padding: 14px 16px 14px 45px;
            border: 2px solid #DBCEA5;
            border-radius: 10px;
            outline: none;
            transition: all 0.3s ease;
            font-size: 1rem;
            background: #fcfbf9;
            color: #333;
        }

        .form-group input:focus {
            border-color: #8A7650;
            background: #fff;
            box-shadow: 0 0 0 4px rgba(138, 118, 80, 0.15);
        }

        .order-summary {
            position: relative;
        }

        .order-summary-title {
            font-size: 1.4rem;
            font-weight: 700;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #DBCEA5;
            color: #6E5034;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .order-summary-title i {
            color: #8A7650;
        }

        .summary-items {
            max-height: 400px;
            overflow-y: auto;
            margin-bottom: 20px;
            padding-right: 5px;
        }

        .summary-item {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 18px;
            padding-bottom: 18px;
            border-bottom: 1px solid rgba(219, 206, 165, 0.3);
        }

        .summary-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .summary-item img {
            width: 75px;
            height: 75px;
            border-radius: 10px;
            object-fit: cover;
            box-shadow: 0 4px 12px rgba(138, 118, 80, 0.12);
            border: 1px solid rgba(219, 206, 165, 0.3);
        }

        .summary-item-details {
            flex-grow: 1;
        }

        .summary-item-details .name {
            font-weight: 700;
            color: #6E5034;
            margin-bottom: 6px;
            font-size: 0.95rem;
            line-height: 1.4;
        }

        .summary-item-details .meta {
            display: flex;
            gap: 12px;
            align-items: center;
            color: #8A7650;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .summary-item-details .meta .quantity {
            background: #ECE7D1;
            padding: 2px 8px;
            border-radius: 4px;
            color: #8A7650;
            font-weight: 700;
        }

        .summary-item .price {
            font-weight: 700;
            color: #8A7650;
            font-size: 1.05rem;
            text-align: right;
            min-width: 120px;
        }

        .summary-calculation {
            background: linear-gradient(135deg, #fcfbf9 0%, #f5f2e9 100%);
            padding: 22px;
            border-radius: 12px;
            margin-top: 25px;
            border: 1px solid rgba(219, 206, 165, 0.3);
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

        .summary-row span:first-child {
            color: #8A7650;
            font-weight: 600;
        }

        .summary-row span:last-child {
            font-weight: 700;
            color: #6E5034;
        }

        .summary-total {
            font-size: 1.4rem;
            font-weight: 800;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 2px dashed #DBCEA5;
            color: #8A7650;
        }

        .summary-total span:first-child {
            color: #6E5034;
        }

        .place-order-btn {
            width: 100%;
            padding: 16px;
            font-size: 1.15rem;
            font-weight: 700;
            background: linear-gradient(135deg, #8A7650 0%, #6E5034 100%);
            color: white;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 25px;
            box-shadow: 0 6px 20px rgba(138, 118, 80, 0.3);
            text-transform: uppercase;
            letter-spacing: 1.5px;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .place-order-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg,
                    transparent,
                    rgba(255, 255, 255, 0.15),
                    transparent);
            transition: left 0.6s ease;
        }

        .place-order-btn:hover {
            background: linear-gradient(135deg, #6E5034 0%, #4D3724 100%);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(138, 118, 80, 0.45);
        }

        .place-order-btn:hover::before {
            left: 100%;
        }

        .place-order-btn:active {
            transform: translateY(0);
            box-shadow: 0 4px 12px rgba(138, 118, 80, 0.3);
        }

        /* Scrollbar styling */
        .summary-items::-webkit-scrollbar {
            width: 6px;
        }

        .summary-items::-webkit-scrollbar-track {
            background: #fcfbf9;
            border-radius: 10px;
        }

        .summary-items::-webkit-scrollbar-thumb {
            background: #DBCEA5;
            border-radius: 10px;
        }

        .summary-items::-webkit-scrollbar-thumb:hover {
            background: #8A7650;
        }

        /* Responsive */
        @media (max-width: 968px) {
            .checkout-content {
                grid-template-columns: 1fr;
            }

            .order-summary {
                position: relative;
                top: 0;
            }

            .checkout-header h1 {
                font-size: 2rem;
            }
        }

        /* Animation */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(15px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .checkout-form,
        .order-summary {
            animation: fadeIn 0.5s ease-out;
        }

        .form-group {
            animation: fadeIn 0.5s ease-out;
            animation-fill-mode: both;
        }

        .form-group:nth-child(1) { animation-delay: 0.1s; }
        .form-group:nth-child(2) { animation-delay: 0.2s; }
        .form-group:nth-child(3) { animation-delay: 0.3s; }
    </style>
@endsection

@section('content')
    <div class="checkout-container">
        <div class="checkout-header">
            <h1>Checkout</h1>
            <p>Lengkapi informasi pengiriman untuk melanjutkan pesanan Anda</p>
        </div>

        <div class="checkout-content">
            <div class="checkout-form">
                <form action="{{ route('checkout.process') }}" method="POST" id="checkout-form">
                    @csrf
                    <!-- Hidden input untuk payment method default (Midtrans) -->
                    <input type="hidden" name="payment_method" value="midtrans">

                    <div class="form-section">
                        <h2 class="form-section-title"><i class="fas fa-shipping-fast"></i> Informasi Pengiriman</h2>
                        
                        <div class="form-group">
                            <label for="name">Nama Lengkap</label>
                            <div class="input-icon-wrapper">
                                <i class="fas fa-user"></i>
                                <input type="text" id="name" name="name" placeholder="Masukkan nama lengkap" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="address">Alamat Lengkap</label>
                            <div class="input-icon-wrapper">
                                <i class="fas fa-map-marker-alt"></i>
                                <input type="text" id="address" name="address" placeholder="Masukkan alamat lengkap" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="phone">Nomor Telepon</label>
                            <div class="input-icon-wrapper">
                                <i class="fas fa-phone-alt"></i>
                                <input type="tel" id="phone" name="phone" placeholder="08xxxxxxxxxx" required>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <div class="order-summary">
                <h2 class="order-summary-title"><i class="fas fa-shopping-bag"></i> Ringkasan Pesanan</h2>

                <div class="summary-items">
                    @foreach ($cartItems as $item)
                        <div class="summary-item">
                            <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}">
                            <div class="summary-item-details">
                                <div class="name">{{ $item['name'] }}</div>
                                <div class="meta">
                                    <div class="unit-price">Rp {{ number_format($item['price'] ?? (int)($item['subtotal'] / max(1, $item['quantity'])), 0, ',', '.') }} / unit</div>
                                    <div class="quantity">Qty: {{ $item['quantity'] }}</div>
                                </div>
                            </div>
                            <div class="price">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</div>
                        </div>
                    @endforeach
                </div>

                <div class="summary-calculation">
                    <div class="summary-row">
                        <span>Subtotal</span>
                        <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
        
                    <div class="summary-row summary-total">
                        <span>Total</span>
                        <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                </div>

                <button type="submit" form="checkout-form" class="place-order-btn">
                    <i class="fas fa-credit-card"></i> Lanjutkan Pembayaran
                </button>
            </div>
        </div>
    </div>
@endsection
