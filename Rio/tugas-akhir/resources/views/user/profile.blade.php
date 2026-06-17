@extends('layouts.app')

@section('title', 'Profil Pengguna')

@section('extra_css')
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .profile-page {
            max-width: 1000px;
            margin: 50px auto;
            padding: 0 20px;
        }

        .profile-header {
            text-align: center;
            margin-bottom: 40px;
            position: relative;
        }

        .profile-header h2 {
            font-size: 2.4rem;
            font-weight: 800;
            color: #6E5034;
            margin-bottom: 8px;
        }

        .profile-header p {
            color: #8A7650;
            font-size: 1.05rem;
            font-weight: 500;
        }

        .profile-header::after {
            content: '';
            display: block;
            width: 70px;
            height: 3px;
            background: #8A7650;
            margin: 15px auto 0;
            border-radius: 2px;
        }

        .profile-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            margin-top: 30px;
        }

        @media (max-width: 768px) {
            .profile-grid {
                grid-template-columns: 1fr;
                gap: 30px;
            }
        }

        .profile-card {
            background: #fff;
            padding: 35px;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(138, 118, 80, 0.08);
            border: 1px solid rgba(219, 206, 165, 0.4);
            transition: all 0.3s ease;
        }
        
        .profile-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 35px rgba(138, 118, 80, 0.15);
        }

        .profile-card h4 {
            font-size: 1.4rem;
            font-weight: 700;
            color: #6E5034;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #DBCEA5;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .profile-card h4 i {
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

        .input-icon-wrapper.textarea-wrapper i {
            top: 22px;
        }

        .form-control {
            width: 100%;
            padding: 14px 16px 14px 45px;
            border: 2px solid #DBCEA5;
            border-radius: 10px;
            font-size: 1rem;
            color: #333;
            transition: all 0.3s ease;
            background: #fcfbf9;
            outline: none;
        }

        .form-control:focus {
            border-color: #8A7650;
            background: #fff;
            box-shadow: 0 0 0 4px rgba(138, 118, 80, 0.15);
        }

        textarea.form-control {
            padding-top: 14px;
            resize: vertical;
        }

        .alert {
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
            flex-direction: column;
            align-items: flex-start;
        }

        .alert-danger ul {
            margin: 0;
            padding-left: 20px;
        }

        .submit-container {
            text-align: center;
            margin-top: 40px;
        }

        .btn-submit {
            background: linear-gradient(135deg, #8A7650 0%, #6E5034 100%);
            color: white;
            padding: 15px 40px;
            border: none;
            border-radius: 10px;
            font-weight: 700;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(138, 118, 80, 0.3);
            text-transform: uppercase;
            letter-spacing: 1px;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .btn-submit:hover {
            background: linear-gradient(135deg, #6E5034 0%, #4D3724 100%);
            transform: translateY(-2px);
            box-shadow: 0 8px 22px rgba(138, 118, 80, 0.45);
        }
    </style>
@endsection

@section('content')
    <div class="profile-page">
        <div class="profile-header">
            <h2>Profil Anda</h2>
            <p>Kelola informasi akun, alamat, dan ubah password Anda secara aman</p>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle" style="font-size: 1.2rem;"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <div style="display: flex; align-items: center; gap: 12px; font-weight: 700; margin-bottom: 8px;">
                    <i class="fas fa-exclamation-triangle" style="font-size: 1.2rem;"></i>
                    <span>Terdapat beberapa kesalahan:</span>
                </div>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('profile.update') }}" method="POST">
            @csrf
            @method('PATCH')

            <div class="profile-grid">
                <div class="profile-card">
                    <h4><i class="fas fa-user-circle"></i> Informasi Akun</h4>
                    <div class="form-group">
                        <label for="name">Nama Lengkap</label>
                        <div class="input-icon-wrapper">
                            <i class="fas fa-user"></i>
                            <input type="text" id="name" name="name" class="form-control"
                                value="{{ auth()->user()->name }}" required placeholder="Masukkan nama lengkap">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="email">Alamat Email</label>
                        <div class="input-icon-wrapper">
                            <i class="fas fa-envelope"></i>
                            <input type="email" id="email" name="email" class="form-control"
                                value="{{ auth()->user()->email }}" required placeholder="Masukkan email aktif">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="address">Alamat Pengiriman</label>
                        <div class="input-icon-wrapper textarea-wrapper">
                            <i class="fas fa-map-marker-alt"></i>
                            <textarea id="address" name="address" class="form-control" rows="4" placeholder="Masukkan alamat lengkap pengiriman">{{ auth()->user()->address }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="profile-card">
                    <h4><i class="fas fa-key"></i> Ubah Password</h4>
                    <div class="form-group">
                        <label for="current_password">Password Saat Ini</label>
                        <div class="input-icon-wrapper">
                            <i class="fas fa-lock"></i>
                            <input type="password" id="current_password" name="current_password" class="form-control" placeholder="Masukkan password lama">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="new_password">Password Baru</label>
                        <div class="input-icon-wrapper">
                            <i class="fas fa-key"></i>
                            <input type="password" id="new_password" name="new_password" class="form-control" placeholder="Masukkan password baru">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="new_password_confirmation">Konfirmasi Password Baru</label>
                        <div class="input-icon-wrapper">
                            <i class="fas fa-shield-alt"></i>
                            <input type="password" id="new_password_confirmation" name="new_password_confirmation"
                                class="form-control" placeholder="Ulangi password baru">
                        </div>
                    </div>
                </div>
            </div>

            <div class="submit-container">
                <button type="submit" class="btn-submit">
                    <i class="fas fa-save"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
@endsection
