<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Halaman Login - Mahesty Mebel</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <!-- FontAwesome -->
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <!-- SB Admin 2 / Bootstrap -->
    <link href="{{ asset('css/sb-admin-2.min.css') }}" rel="stylesheet">
    <style>
        body {
            font-family: 'Nunito', sans-serif;
            background-color: #EAEFF4;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }
        .login-card {
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            width: 100%;
            max-width: 380px;
            padding: 30px 24px;
            text-align: center;
        }
        .brand-logo {
            width: 85px;
            height: 85px;
            object-fit: contain;
            margin-bottom: 15px;
            border-radius: 50%;
            background: #fff;
            padding: 5px;
            box-shadow: 0 3px 8px rgba(0,0,0,0.1);
        }
        .brand-title {
            font-size: 19px;
            font-weight: 700;
            color: #4A5568;
            margin-bottom: 25px;
        }
        .login-subtitle {
            font-size: 17px;
            font-weight: 600;
            color: #4A5568;
            margin-bottom: 20px;
        }
        .input-group {
            margin-bottom: 16px;
        }
        .form-control {
            border: 1px solid #CBD5E0;
            border-right: none;
            height: 42px;
            font-size: 14px;
            color: #4A5568;
            border-radius: 4px 0 0 4px;
            padding-left: 12px;
        }
        .form-control:focus {
            border-color: #A0AEC0;
            box-shadow: none;
        }
        .input-group-text {
            background-color: #EDF2F7;
            border: 1px solid #CBD5E0;
            border-left: none;
            width: 42px;
            height: 42px;
            justify-content: center;
            color: #718096;
            border-radius: 0 4px 4px 0;
            padding: 0;
        }
        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 12.5px;
            margin-bottom: 22px;
        }
        .custom-control-label {
            color: #718096;
            cursor: pointer;
            user-select: none;
        }
        .forgot-link {
            color: #3182CE;
            text-decoration: none;
        }
        .forgot-link:hover {
            text-decoration: underline;
        }
        .btn-masuk {
            background-color: #10B981;
            color: #ffffff;
            border: none;
            width: 100%;
            height: 42px;
            font-weight: 700;
            font-size: 14px;
            border-radius: 4px;
            transition: background-color 0.2s;
            margin-bottom: 25px;
        }
        .btn-masuk:hover {
            background-color: #059669;
            color: #ffffff;
        }
        .footer-text {
            font-size: 12px;
            color: #A0AEC0;
            margin: 0;
        }
        .alert {
            padding: 8px 12px;
            font-size: 13px;
            margin-bottom: 16px;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <!-- Logo -->
        <img src="{{ asset('img/logo mahesty mebel.png') }}" class="brand-logo" alt="Logo Mahesty Mebel" onerror="this.src='{{ asset('img/undraw_posting_photo.svg') }}'">
        
        <!-- Brand Title -->
        <div class="brand-title">Mahesty Mebel</div>
        
        <!-- Subtitle -->
        <div class="login-subtitle">Halaman Login</div>

        @if($errors->any())
            <div class="alert alert-danger text-left">
                {{ $errors->first() }}
            </div>
        @endif

        <!-- Form -->
        <form action="{{ route('login') }}" method="POST">
            @csrf
            
            <!-- Email Input Group -->
            <div class="input-group">
                <input type="email" name="email" id="email" class="form-control" placeholder="Email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                <div class="input-group-append">
                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                </div>
            </div>

            <!-- Password Input Group -->
            <div class="input-group">
                <input type="password" name="password" id="password" class="form-control" placeholder="Kata Sandi" required autocomplete="current-password">
                <div class="input-group-append" style="cursor: pointer;">
                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                </div>
            </div>

            <!-- Options (Show Password) -->
            <div class="form-options">
                <div class="custom-control custom-checkbox text-left">
                    <input type="checkbox" class="custom-control-input" id="showPassword">
                    <label class="custom-control-label" for="showPassword">Tampilkan kata sandi</label>
                </div>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="btn btn-masuk">Masuk</button>
        </form>

        <!-- Footer -->
        <p class="footer-text">Hak Cipta © Mahesty Mebel</p>
    </div>

    <!-- Scripts -->
    <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            // Toggle Password Visibility
            $('#showPassword').on('change', function() {
                const passwordField = $('#password');
                if ($(this).is(':checked')) {
                    passwordField.attr('type', 'text');
                } else {
                    passwordField.attr('type', 'password');
                }
            });
        });
    </script>
</body>
</html>
