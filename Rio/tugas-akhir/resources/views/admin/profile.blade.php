@extends('layouts.admin')

@section('page_title', 'Profil Admin')
@section('breadcrumb', 'Profil')

@section('content')
    <style>
        /* Modern Profile CSS with Premium Design Aesthetics */
        .profile-container {
            animation: fadeInSlide 0.6s ease-out;
        }

        .premium-card {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(138, 118, 80, 0.08);
            border: 1px solid rgba(219, 206, 165, 0.35);
            overflow: hidden;
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            margin-bottom: 30px;
        }

        .premium-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 38px rgba(138, 118, 80, 0.15);
        }

        .profile-hero {
            background: linear-gradient(135deg, #8A7650 0%, #5c4e33 100%);
            padding: 40px 30px;
            text-align: center;
            color: white;
            position: relative;
        }

        .profile-hero::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 40px;
            background: linear-gradient(to top, rgba(255, 255, 255, 0.1), transparent);
            pointer-events: none;
        }

        .avatar-wrapper {
            position: relative;
            width: 130px;
            height: 130px;
            margin: 0 auto 20px;
        }

        .avatar-glow {
            position: absolute;
            top: -5px;
            left: -5px;
            right: -5px;
            bottom: -5px;
            border-radius: 50%;
            background: linear-gradient(45deg, #DBCEA5, #8E977D);
            opacity: 0.7;
            filter: blur(8px);
            animation: pulseGlow 3s infinite alternate;
        }

        .profile-avatar {
            position: relative;
            width: 120px;
            height: 120px;
            background: #ECE7D1;
            border: 4px solid #ffffff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 50px;
            color: #8A7650;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
            z-index: 2;
            transition: transform 0.5s ease;
        }

        .premium-card:hover .profile-avatar {
            transform: scale(1.05) rotate(5deg);
        }

        .profile-name {
            font-size: 1.6rem;
            font-weight: 700;
            margin-bottom: 6px;
            letter-spacing: 0.5px;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.15);
        }

        .profile-email {
            font-size: 0.95rem;
            opacity: 0.9;
            font-weight: 500;
            background: rgba(255, 255, 255, 0.15);
            padding: 4px 14px;
            border-radius: 30px;
            display: inline-block;
            backdrop-filter: blur(4px);
        }

        .profile-details {
            padding: 30px;
        }

        .detail-item {
            display: flex;
            align-items: center;
            padding: 16px 0;
            border-bottom: 1px solid rgba(219, 206, 165, 0.3);
            transition: background 0.2s ease;
        }

        .detail-item:hover {
            background-color: rgba(236, 231, 209, 0.15);
            padding-left: 8px;
            border-radius: 8px;
        }

        .detail-item:last-child {
            border-bottom: none;
        }

        .detail-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: #ECE7D1;
            color: #8A7650;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            margin-right: 18px;
            box-shadow: 0 4px 8px rgba(138, 118, 80, 0.05);
        }

        .detail-info {
            flex-grow: 1;
        }

        .detail-label {
            font-size: 0.8rem;
            color: #999;
            text-transform: uppercase;
            font-weight: 600;
            letter-spacing: 0.8px;
            margin-bottom: 2px;
        }

        .detail-value {
            font-size: 1rem;
            color: #333;
            font-weight: 700;
        }

        .badge-premium-role {
            background: linear-gradient(135deg, #8E977D 0%, #6f785e 100%);
            color: white;
            font-size: 0.8rem;
            padding: 3px 12px;
            border-radius: 20px;
            font-weight: 700;
            letter-spacing: 0.5px;
            display: inline-block;
            box-shadow: 0 4px 10px rgba(142, 151, 125, 0.2);
        }

        .badge-premium-status {
            background: linear-gradient(135deg, #8A7650 0%, #736140 100%);
            color: white;
            font-size: 0.8rem;
            padding: 3px 12px;
            border-radius: 20px;
            font-weight: 700;
            letter-spacing: 0.5px;
            display: inline-block;
            box-shadow: 0 4px 10px rgba(138, 118, 80, 0.2);
        }

        .card-header-premium {
            padding: 24px 30px;
            background: #ffffff;
            border-bottom: 1px solid rgba(219, 206, 165, 0.35);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-title-premium {
            margin: 0;
            font-size: 1.25rem;
            font-weight: 700;
            color: #8A7650;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .card-title-premium i {
            color: #8E977D;
        }

        .card-body-premium {
            padding: 30px;
        }

        /* Modern Button Styling */
        .btn-modern-primary {
            background: linear-gradient(135deg, #8A7650 0%, #6E5034 100%);
            border: none;
            color: white;
            padding: 12px 28px;
            font-weight: 700;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(138, 118, 80, 0.3);
            transition: all 0.3s ease;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-modern-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 22px rgba(138, 118, 80, 0.45);
            color: white;
            text-decoration: none;
        }

        .btn-modern-secondary {
            background: #8E977D;
            border: none;
            color: white;
            padding: 10px 24px;
            font-weight: 700;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(142, 151, 125, 0.25);
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .btn-modern-secondary:hover {
            background: #778066;
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(142, 151, 125, 0.4);
            color: white;
        }

        /* Notifications style */
        .notif-wrapper {
            max-height: 380px;
            overflow-y: auto;
            padding-right: 5px;
        }

        .notif-wrapper::-webkit-scrollbar {
            width: 6px;
        }

        .notif-wrapper::-webkit-scrollbar-thumb {
            background-color: #DBCEA5;
            border-radius: 3px;
        }

        .premium-notif-item {
            display: flex;
            align-items: flex-start;
            padding: 18px;
            margin-bottom: 15px;
            border-radius: 12px;
            background: #fcfbf9;
            border: 1px solid rgba(219, 206, 165, 0.2);
            transition: all 0.25s ease;
        }

        .premium-notif-item:hover {
            background: #ffffff;
            transform: translateX(4px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.04);
            border-color: rgba(138, 118, 80, 0.25);
        }

        .notif-icon-circle {
            width: 42px;
            height: 42px;
            background: rgba(138, 118, 80, 0.1);
            color: #8A7650;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            margin-right: 16px;
            flex-shrink: 0;
            transition: all 0.3s ease;
        }

        .premium-notif-item:hover .notif-icon-circle {
            background: #8A7650;
            color: white;
            transform: scale(1.05);
        }

        .notif-info {
            flex-grow: 1;
        }

        .notif-time {
            font-size: 0.78rem;
            color: #aaa;
            font-weight: 600;
            margin-bottom: 4px;
        }

        .notif-text {
            font-size: 0.92rem;
            color: #444;
            font-weight: 700;
            margin-bottom: 2px;
        }

        .notif-meta {
            font-size: 0.9rem;
            color: #8A7650;
            font-weight: 700;
        }

        /* Modern Table Style */
        .table-responsive-premium {
            overflow-x: auto;
            border-radius: 12px;
            border: 1px solid rgba(219, 206, 165, 0.3);
        }

        .table-premium {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        .table-premium th {
            background: #ECE7D1;
            padding: 18px 24px;
            color: #8A7650;
            font-weight: 700;
            font-size: 0.85rem;
            letter-spacing: 0.6px;
            text-transform: uppercase;
            border-bottom: 2px solid rgba(138, 118, 80, 0.15);
        }

        .table-premium td {
            padding: 16px 24px;
            border-bottom: 1px solid rgba(219, 206, 165, 0.15);
            font-size: 0.95rem;
            color: #555;
            font-weight: 500;
        }

        .table-premium tbody tr {
            transition: all 0.2s ease;
        }

        .table-premium tbody tr:hover {
            background-color: #fcfbf9;
        }

        .table-premium tbody tr:last-child td {
            border-bottom: none;
        }

        .customer-avatar-mini {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #DBCEA5;
            color: #8A7650;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.9rem;
            margin-right: 12px;
            vertical-align: middle;
        }

        .empty-state {
            text-align: center;
            padding: 40px;
            color: #999;
        }

        .empty-state i {
            font-size: 3rem;
            color: #DBCEA5;
            margin-bottom: 15px;
            display: block;
        }

        /* Form styling inside Modal */
        .form-label-modern {
            font-weight: 700;
            color: #8A7650;
            font-size: 0.9rem;
            margin-bottom: 8px;
            display: inline-block;
        }

        .form-input-modern {
            border-radius: 8px !important;
            border: 1px solid #DBCEA5 !important;
            padding: 12px 16px !important;
            font-size: 0.95rem !important;
            transition: all 0.3s ease !important;
            background-color: #ffffff !important;
        }

        .form-input-modern:focus {
            border-color: #8A7650 !important;
            box-shadow: 0 0 0 4px rgba(138, 118, 80, 0.15) !important;
            background-color: #ffffff !important;
        }

        /* Animations */
        @keyframes pulseGlow {
            0% {
                transform: scale(0.98);
                opacity: 0.5;
            }
            100% {
                transform: scale(1.03);
                opacity: 0.85;
            }
        }

        @keyframes fadeInSlide {
            0% {
                opacity: 0;
                transform: translateY(15px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>

    <div class="profile-container">
        <div class="row">
            <!-- Profile Card -->
            <div class="col-lg-5 col-xl-4">
                <div class="premium-card">
                    <div class="profile-hero">
                        <div class="avatar-wrapper">
                            <div class="avatar-glow"></div>
                            <div class="profile-avatar">
                                <i class="fas fa-user-shield"></i>
                            </div>
                        </div>
                        <div class="profile-name">{{ $admin->name }}</div>
                        <span class="profile-email"><i class="far fa-envelope mr-1"></i> {{ $admin->email }}</span>
                    </div>
                    <div class="profile-details">
                        <div class="detail-item">
                            <div class="detail-icon">
                                <i class="fas fa-crown"></i>
                            </div>
                            <div class="detail-info">
                                <div class="detail-label">Peran (Role)</div>
                                <div class="detail-value">
                                    <span class="badge-premium-role">
                                        {{ str_replace('_', ' ', ucfirst($admin->role)) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-icon">
                                <i class="fas fa-toggle-on"></i>
                            </div>
                            <div class="detail-info">
                                <div class="detail-label">Status Akun</div>
                                <div class="detail-value">
                                    <span class="badge-premium-status">Aktif</span>
                                </div>
                            </div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-icon">
                                <i class="far fa-calendar-alt"></i>
                            </div>
                            <div class="detail-info">
                                <div class="detail-label">Bergabung Sejak</div>
                                <div class="detail-value">{{ $admin->created_at->format('d F Y') }}</div>
                            </div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-icon">
                                <i class="far fa-clock"></i>
                            </div>
                            <div class="detail-info">
                                <div class="detail-label">Zona Waktu</div>
                                <div class="detail-value">WIB (UTC+7)</div>
                            </div>
                        </div>

                        <div class="text-center mt-4 pt-2">
                            <button type="button" class="btn-modern-primary btn-block justify-content-center" data-toggle="modal" data-target="#editProfileModal">
                                <i class="fas fa-user-edit"></i> Edit Profil
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Notifications Panel -->
            <div class="col-lg-7 col-xl-8">
                <div class="premium-card">
                    <div class="card-header-premium">
                        <h3 class="card-title-premium">
                            <i class="fas fa-bell"></i> Notifikasi Pesanan Terbaru
                        </h3>
                        <span class="badge badge-pill badge-light text-muted border" style="font-size: 0.8rem; padding: 6px 12px;">
                            {{ $notifications->count() }} Pesanan
                        </span>
                    </div>
                    <div class="card-body-premium">
                        <div class="notif-wrapper">
                            @forelse ($notifications as $order)
                                <div class="premium-notif-item">
                                    <div class="notif-icon-circle">
                                        <i class="fas fa-shopping-cart"></i>
                                    </div>
                                    <div class="notif-info">
                                        <div class="notif-time">
                                            <i class="far fa-clock mr-1"></i> {{ $order->created_at->diffForHumans() }} ({{ $order->created_at->format('d M, H:i') }})
                                        </div>
                                        <div class="notif-text">Pesanan baru #{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }} masuk dari <strong>{{ $order->user->name }}</strong></div>
                                        <div class="notif-meta">Total Belanja: Rp {{ number_format($order->total, 0, ',', '.') }}</div>
                                    </div>
                                </div>
                            @empty
                                <div class="empty-state">
                                    <i class="fas fa-inbox"></i>
                                    <p class="mb-0 font-weight-bold" style="color:#8E977D;">Tidak ada notifikasi pesanan baru saat ini.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Customer Purchase History -->
        <div class="row">
            <div class="col-12">
                <div class="premium-card">
                    <div class="card-header-premium">
                        <h3 class="card-title-premium">
                            <i class="fas fa-chart-line"></i> Riwayat Transaksi Pelanggan Terbaru
                        </h3>
                    </div>
                    <div class="card-body-premium">
                        @if ($customers->count() > 0)
                            <div class="table-responsive-premium">
                                <table class="table-premium">
                                    <thead>
                                        <tr>
                                            <th>Nama Pelanggan</th>
                                            <th>Alamat Email</th>
                                            <th>Jumlah Pesanan</th>
                                            <th class="text-right">Total Transaksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($customers as $customer)
                                            <tr>
                                                <td>
                                                    <div class="customer-avatar-mini">
                                                        {{ strtoupper(substr($customer->name, 0, 1)) }}
                                                    </div>
                                                    <span class="font-weight-bold text-dark">{{ $customer->name }}</span>
                                                </td>
                                                <td>{{ $customer->email }}</td>
                                                <td>
                                                    <span class="badge badge-light border text-dark font-weight-bold" style="padding: 6px 12px; border-radius: 6px;">
                                                        <i class="fas fa-box mr-1 text-muted"></i> {{ $customer->orders->count() }} pesanan
                                                    </span>
                                                </td>
                                                <td class="text-right font-weight-bold" style="color: #8A7650; font-size: 1.05rem;">
                                                    Rp {{ number_format($customer->orders->sum('total'), 0, ',', '.') }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="empty-state">
                                <i class="fas fa-users-slash"></i>
                                <p class="mb-0 font-weight-bold" style="color:#8E977D;">Belum ada riwayat transaksi pelanggan yang tercatat.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Profile Modal -->
    <div class="modal fade" id="editProfileModal" tabindex="-1" role="dialog" aria-labelledby="editProfileModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content" style="border-radius: 16px; overflow: hidden; border: none; box-shadow: 0 15px 40px rgba(0,0,0,0.2);">
                <div class="modal-header" style="background: linear-gradient(135deg, #8A7650 0%, #6E5034 100%); color: white; padding: 20px 25px;">
                    <h5 class="modal-title" id="editProfileModalLabel" style="font-weight: 700; letter-spacing: 0.5px;">
                        <i class="fas fa-user-edit mr-2"></i> Edit Profil Admin
                    </h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close" style="color: white; opacity: 0.8; outline: none;">
                        <span aria-hidden="true" style="color: white;">×</span>
                    </button>
                </div>
                <form action="{{ route('admin.profile.update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body" style="padding: 30px; background-color: #fcfbf9;">
                        <div class="form-group mb-3">
                            <label for="name" class="form-label-modern">Nama Lengkap</label>
                            <input type="text" class="form-control form-input-modern" id="name" name="name" value="{{ $admin->name }}" required>
                        </div>
                        <div class="form-group mb-4">
                            <label for="email" class="form-label-modern">Alamat Email</label>
                            <input type="email" class="form-control form-input-modern" id="email" name="email" value="{{ $admin->email }}" required>
                        </div>
                        <div style="border-top: 1px dashed #DBCEA5; margin: 25px 0;"></div>
                        <div class="form-group mb-3">
                            <label for="password" class="form-label-modern">Password Baru <span class="text-muted font-weight-normal">(Opsional)</span></label>
                            <input type="password" class="form-control form-input-modern" id="password" name="password" placeholder="Kosongkan jika tidak ingin diubah">
                        </div>
                        <div class="form-group mb-0">
                            <label for="password_confirmation" class="form-label-modern">Konfirmasi Password Baru</label>
                            <input type="password" class="form-control form-input-modern" id="password_confirmation" name="password_confirmation" placeholder="Ulangi password baru">
                        </div>
                    </div>
                    <div class="modal-footer" style="background-color: #ECE7D1; border-top: 1px solid rgba(219, 206, 165, 0.35); padding: 20px 30px; display: flex; justify-content: flex-end; gap: 12px;">
                        <button class="btn-modern-secondary" type="button" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn-modern-primary">
                            <i class="fas fa-save"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
