<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>@yield('title', 'Mahesty Mebel')</title>
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="{{ asset('css/sb-admin-2.min.css') }}" rel="stylesheet">
    <style>
        .bg-gradient-wood{background-color:#3E2723;background-image:linear-gradient(180deg,#5D4037 10%,#3E2723 100%)}
        .sidebar .collapse-inner .collapse-item{color:#d7ccc8}
        .sidebar .collapse-inner .collapse-item:hover{color:#ffffff}
        .sidebar-brand-text{font-weight:800;font-size:1.25rem;letter-spacing:.3px}
        .sidebar .nav-item{margin-bottom:.8rem}
        .sidebar .nav-item .nav-link{padding:1.1rem 1.2rem;color:#f1e6d8;border-radius:.5rem;transition:.15s ease;display:flex;align-items:center}
        .sidebar .nav-item .nav-link span{font-weight:600;font-size:1.08rem;letter-spacing:.2px;line-height:1.3}
        .sidebar .nav-item .nav-link i{font-size:1.1rem;margin-right:.8rem;color:#cbb79f;width:20px;text-align:center}
        .sidebar .nav-item .nav-link:hover{background:rgba(255,255,255,.12);color:#fff}
        .sidebar .nav-item .nav-link:hover i{color:#D4AF37}
        .sidebar .nav-item{margin-bottom:1.2rem}
        .sidebar .collapse-inner{padding:.75rem 0}
        .sidebar .collapse-inner .collapse-item{font-weight:600;font-size:.98rem;padding:.55rem 1rem}
        .sidebar .collapse-inner .collapse-item.active, .sidebar .collapse-inner .collapse-item:focus{color:#ffffff}
        #accordionSidebar{display:flex;flex-direction:column;min-height:100vh;padding-top:.25rem}
        .sidebar .nav-item:first-of-type{margin-top:2.5rem}
        .logout-item{margin-top:auto}
        .sidebar-brand{padding:2rem 1rem;margin-bottom:2.5rem;height:auto !important}
        .sidebar-brand .brand-logo{width:85px;height:85px;object-fit:contain;display:block;margin:0 auto 15px;border-radius:50%;box-shadow:0 3px 8px rgba(0,0,0,.25);background:#fff;padding: 5px;}
        .sidebar-brand .sidebar-brand-text{margin:0;font-size:1.3rem;font-weight:800;color:#ffffff;text-transform:uppercase;text-align:center}
        .sidebar-divider{border-top:1px solid rgba(255,255,255,.15);margin:.75rem 0}
    </style>
    @yield('styles')
</head>
<body id="page-top">
<div id="wrapper">
    <ul class="navbar-nav bg-gradient-wood sidebar sidebar-dark accordion" id="accordionSidebar">
        <a class="sidebar-brand d-flex flex-column align-items-center justify-content-center" href="{{ route('dashboard') }}">
            <img src="{{ asset('img/logo mahesty mebel.png') }}" class="brand-logo" alt="Mahesty Mebel" onerror="this.src='{{ asset('img/undraw_posting_photo.svg') }}'">
            <div class="sidebar-brand-text">Mahesty Mebel</div>
        </a>
        <hr class="sidebar-divider my-0">
        <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}"><i class="fas fa-tachometer-alt"></i><span>Dashboard</span></a></li>
        <li class="nav-item">
            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTransaksi" aria-expanded="false" aria-controls="collapseTransaksi">
                <i class="fas fa-exchange-alt"></i><span>Transaksi</span>
            </a>
            <div id="collapseTransaksi" class="collapse" data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item" href="{{ route('pemasukan.index') }}">Pesanan (Pemasukan)</a>
                    <a class="collapse-item" href="{{ route('pengeluaran.index') }}">Pengeluaran</a>
                </div>
            </div>
        </li>
        <li class="nav-item"><a class="nav-link" href="{{ route('forecasting.index') }}"><i class="fas fa-chart-line"></i><span>Forecasting</span></a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('laporan.index') }}"><i class="fas fa-file-alt"></i><span>Laporan</span></a></li>
        <hr class="sidebar-divider">
        <li class="nav-item logout-item"><a class="nav-link" href="{{ route('logout') }}" onclick="return confirm('Anda yakin ingin logout?')"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a></li>
    </ul>
    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">
            <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                <!-- Sidebar Toggle (Topbar) -->
                <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                    <i class="fa fa-bars"></i>
                </button>
                
                <!-- Topbar Title -->
                <div class="d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100">
                    <h1 class="h4 mb-0 text-gray-800">Selamat Datang, {{ Auth::user()->name ?? 'Admin' }}</h1>
                </div>

                <!-- Topbar Navbar -->
                <ul class="navbar-nav ml-auto">
                    <!-- Nav Item - User Information -->
                    <li class="nav-item dropdown no-arrow">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <span class="mr-2 d-none d-lg-inline text-gray-600 small">{{ Auth::user()->name ?? 'Admin' }}</span>
                            <img class="img-profile rounded-circle" src="{{ asset('img/boy(2).png') }}" style="width: 32px; height: 32px;" onerror="this.src='{{ asset('img/undraw_posting_photo.svg') }}'">
                        </a>
                        <!-- Dropdown - User Information -->
                        <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                            <a class="dropdown-item" href="{{ route('admin.index') }}">
                                <i class="fas fa-user-cog fa-sm fa-fw mr-2 text-gray-400"></i>
                                Kelola Admin
                            </a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="{{ route('logout') }}" onclick="return confirm('Anda yakin ingin logout?')">
                                <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                Logout
                            </a>
                        </div>
                    </li>
                </ul>
            </nav>
            <div class="container-fluid">
                @yield('content')
            </div>
        </div>
        <footer class="sticky-footer bg-white"><div class="container my-auto"><div class="copyright">Mahesty Mebel 2026</div></div></footer>
    </div>
</div>
<a class="scroll-to-top rounded" href="#page-top"><i class="fas fa-angle-up"></i></a>
<script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('vendor/jquery-easing/jquery.easing.min.js') }}"></script>
<script src="{{ asset('js/sb-admin-2.min.js') }}"></script>
@yield('scripts')
</body>
</html>
