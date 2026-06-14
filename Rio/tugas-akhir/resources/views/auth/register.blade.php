@extends('layouts.app')

@section('title', 'Daftar Akun Baru - Mahesty Mebel')

@section('extra_css')
<style>
  .auth-container {
    max-width: 500px;
    margin: 60px auto;
    padding: 40px;
    background: #ffffff;
    border-radius: 12px;
    border: 1px solid #DBCEA5;
    box-shadow: 0 10px 30px rgba(138, 118, 80, 0.1);
  }
  
  .auth-title {
    font-size: 2rem;
    font-weight: 700;
    text-align: center;
    margin-bottom: 30px;
    color: #8A7650;
  }
  
  .input-group {
    margin-bottom: 20px;
  }
  
  .input-label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #8A7650;
    font-size: 0.95rem;
  }
  
  .input {
    width: 100%;
    padding: 14px 18px;
    border: 1px solid #DBCEA5;
    border-radius: 8px;
    font-size: 1rem;
    background-color: #fdfdfc;
    transition: all 0.3s;
  }
  
  .input:focus {
    border-color: #8A7650;
    outline: none;
    box-shadow: 0 0 0 3px rgba(138, 118, 80, 0.15);
  }
  
  .btn-submit {
    width: 100%;
    padding: 14px;
    background: #8A7650;
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 1.1rem;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.3s, transform 0.2s;
    margin-top: 10px;
  }
  
  .btn-submit:hover {
    background: #736140;
    transform: translateY(-2px);
  }
  
  .register-link {
    text-align: center;
    margin-top: 25px;
    color: #666;
    font-size: 0.95rem;
  }

  .register-link a {
    color: #8A7650;
    font-weight: 600;
    text-decoration: none;
    transition: color 0.3s;
  }

  .register-link a:hover {
    color: #736140;
    text-decoration: underline;
  }

  .alert {
    padding: 15px;
    margin-bottom: 25px;
    border-radius: 8px;
    border: 1px solid transparent;
  }

  .alert-danger {
    color: #721c24;
    background-color: #f8d7da;
    border-color: #f5c6cb;
  }

  .alert-success {
    color: #155724;
    background-color: #d4edda;
    border-color: #c3e6cb;
  }

  .error-list {
    margin: 0;
    padding-left: 20px;
  }

  .error-list li {
    font-size: 0.95rem;
  }
</style>
@endsection

@section('content')
<div class="auth-container">
  <div class="auth-title">Daftar Akun Baru</div>
  
  @if ($errors->any())
    <div class="alert alert-danger">
      <ul class="error-list">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  @if (session('success'))
    <div class="alert alert-success">
      {{ session('success') }}
    </div>
  @endif

  <form action="{{ route('register.post') }}" method="POST">
    @csrf
    
    <div class="input-group">
      <label class="input-label">Nama Lengkap</label>
      <input type="text" class="input" name="name" placeholder="Masukkan nama lengkap Anda" value="{{ old('name') }}" required />
    </div>
    
    <div class="input-group">
      <label class="input-label">Alamat Email</label>
      <input type="email" class="input" name="email" placeholder="Contoh: rio@gmail.com" value="{{ old('email') }}" required />
    </div>
    
    <div class="input-group">
      <label class="input-label">Password</label>
      <input type="password" class="input" name="password" placeholder="Buat password (minimal 8 karakter)" required />
    </div>
    
    <div class="input-group">
      <label class="input-label">Konfirmasi Password</label>
      <input type="password" class="input" name="password_confirmation" placeholder="Ulangi password Anda" required />
    </div>
    
    <button type="submit" class="btn-submit">DAFTAR SEKARANG</button>
  </form>
  
  <div class="register-link">
    Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
  </div>
</div>
@endsection