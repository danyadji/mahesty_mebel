@extends('layouts.app')

@section('title', 'Pembayaran')

@section('extra_css')
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .payment-container {
            max-width: 700px;
            margin: 50px auto;
            padding: 40px;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 10px 35px rgba(138, 118, 80, 0.08);
            border: 1px solid rgba(219, 206, 165, 0.4);
            text-align: center;
        }

        .payment-header {
            margin-bottom: 35px;
            position: relative;
        }

        .payment-header h1 {
            font-size: 2.2rem;
            font-weight: 800;
            color: #6E5034;
            margin-bottom: 10px;
        }

        .payment-header p {
            color: #8A7650;
            font-size: 1.05rem;
            font-weight: 500;
        }

        .payment-header::after {
            content: '';
            display: block;
            width: 65px;
            height: 3px;
            background: #8A7650;
            margin: 15px auto 0;
            border-radius: 2px;
        }

        .payment-info {
            background: linear-gradient(135deg, #fcfbf9 0%, #f5f2e9 100%);
            padding: 25px 30px;
            border-radius: 12px;
            margin-bottom: 35px;
            border: 1px solid rgba(219, 206, 165, 0.3);
            text-align: left;
        }

        .payment-info-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
            padding-bottom: 12px;
            border-bottom: 1px solid rgba(219, 206, 165, 0.25);
        }

        .payment-info-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .payment-info-label {
            font-weight: 600;
            color: #8A7650;
            font-size: 0.95rem;
        }

        .payment-info-value {
            font-weight: 800;
            color: #6E5034;
            font-size: 1.05rem;
        }

        .payment-info-value.amount {
            color: #8A7650;
            font-size: 1.2rem;
        }

        .snap-container {
            margin-top: 35px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 120px;
        }

        .loading {
            display: inline-block;
            width: 45px;
            height: 45px;
            border: 4px solid #ECE7D1;
            border-top-color: #8A7650;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        .btn-pay-now {
            padding: 14px 30px;
            font-size: 1.1rem;
            font-weight: 700;
            background: linear-gradient(135deg, #8A7650 0%, #6E5034 100%);
            color: white;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            box-shadow: 0 5px 15px rgba(138, 118, 80, 0.3);
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .btn-pay-now:hover {
            background: linear-gradient(135deg, #6E5034 0%, #4D3724 100%);
            transform: translateY(-2px);
            box-shadow: 0 8px 22px rgba(138, 118, 80, 0.45);
            color: white;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }
    </style>
@endsection

@section('content')
    <div class="payment-container">
        <div class="payment-header">
            <h1><i class="fas fa-wallet" style="color: #8A7650; margin-right: 5px;"></i> Pembayaran</h1>
            <p>Silakan selesaikan pembayaran Anda secara aman melalui Midtrans</p>
        </div>

        <div class="payment-info">
            <div class="payment-info-item">
                <span class="payment-info-label"><i class="fas fa-receipt"></i> Nomor Pesanan:</span>
                <span class="payment-info-value">#{{ $order->id }}</span>
            </div>
            <div class="payment-info-item">
                <span class="payment-info-label"><i class="fas fa-coins"></i> Total Pembayaran:</span>
                <span class="payment-info-value amount">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
            </div>
            <div class="payment-info-item">
                <span class="payment-info-label"><i class="fas fa-wallet"></i> Metode Pembayaran:</span>
                <span class="payment-info-value">{{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}</span>
            </div>
        </div>

        <div class="snap-container">
            <div id="snap-container"></div>
            <div id="loading" class="loading" style="display: none;"></div>
            <button id="btn-pay" onclick="initSnapPayment()" class="btn-pay-now" style="display: none;">
                <i class="fas fa-external-link-alt"></i> Buka Halaman Pembayaran
            </button>
            <div id="error-message" style="display: none; color: #dc3545; font-weight: 600; margin-top: 20px;"></div>
        </div>
    </div>
@endsection

@section('extra_js')
    @if (config('midtrans.is_production'))
        <script src="https://app.midtrans.com/snap/snap.js" data-client-key="{{ $clientKey }}"></script>
    @else
        <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ $clientKey }}"></script>
    @endif

    <script>
        // Debug info
        console.log('Snap Token:', '{{ $snapToken }}');
        console.log('Client Key:', '{{ $clientKey }}');

        let snapLoaded = false;
        let retryCount = 0;
        const maxRetries = 10;

        // Check if Snap JS is loaded
        function checkSnapLoaded() {
            if (typeof window.snap !== 'undefined' && typeof window.snap.pay === 'function') {
                snapLoaded = true;
                console.log('Snap JS loaded successfully');
                document.getElementById('btn-pay').style.display = 'none';
                initSnapPayment();
            } else {
                retryCount++;
                if (retryCount < maxRetries) {
                    console.log('Waiting for Snap JS to load... (' + retryCount + '/' + maxRetries + ')');
                    setTimeout(checkSnapLoaded, 500);
                } else {
                    console.error('Snap JS failed to load after ' + maxRetries + ' attempts');
                    document.getElementById('loading').style.display = 'none';
                    document.getElementById('btn-pay').style.display = 'inline-flex';
                    document.getElementById('error-message').style.display = 'block';
                    document.getElementById('error-message').innerHTML =
                        '<i class="fas fa-exclamation-triangle"></i> Gagal memuat halaman pembayaran otomatis. Silakan klik tombol di atas untuk membuka pembayaran secara manual.';
                }
            }
        }

        // Wait for Snap JS to load
        function initSnapPayment() {
            if (typeof window.snap === 'undefined' || typeof window.snap.pay !== 'function') {
                console.error('Snap JS belum ter-load');
                document.getElementById('btn-pay').style.display = 'inline-flex';
                document.getElementById('error-message').style.display = 'block';
                document.getElementById('error-message').innerHTML =
                    '<i class="fas fa-exclamation-triangle"></i> Gagal memuat halaman pembayaran otomatis. Silakan klik tombol di atas untuk membuka pembayaran secara manual.';
                return;
            }

            const snapToken = '{{ $snapToken }}';
            if (!snapToken || snapToken.trim() === '') {
                alert('Error: Snap token tidak tersedia. Silakan hubungi administrator.');
                console.error('Snap token kosong');
                document.getElementById('error-message').style.display = 'block';
                document.getElementById('error-message').innerHTML = '<i class="fas fa-exclamation-triangle"></i> Error: Snap token tidak tersedia.';
                return;
            }

            // Hide button and show loading
            document.getElementById('btn-pay').style.display = 'none';
            document.getElementById('loading').style.display = 'block';
            document.getElementById('error-message').style.display = 'none';

            // Open Snap popup
            window.snap.pay(snapToken, {
                onSuccess: function(result) {
                    console.log('Payment Success:', result);
                    document.getElementById('loading').style.display = 'none';
                    window.location.href = '{{ route('checkout.finish', $order->id) }}';
                },
                onPending: function(result) {
                    console.log('Payment Pending:', result);
                    document.getElementById('loading').style.display = 'none';
                    window.location.href = '{{ route('checkout.unfinish', $order->id) }}';
                },
                onError: function(result) {
                    console.log('Payment Error:', result);
                    document.getElementById('loading').style.display = 'none';
                    alert('Terjadi kesalahan saat proses pembayaran. Silakan coba lagi.');
                    window.location.href = '{{ route('checkout.error', $order->id) }}';
                },
                onClose: function() {
                    console.log('Payment Popup Closed');
                    document.getElementById('loading').style.display = 'none';
                }
            });
        }

        // Initialize when page loads
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', function() {
                setTimeout(checkSnapLoaded, 1000);
            });
        } else {
            setTimeout(checkSnapLoaded, 1000);
        }
    </script>
@endsection
