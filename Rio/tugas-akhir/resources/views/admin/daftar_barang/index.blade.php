@extends('layouts.admin')

@section('page_title', 'Daftar Barang')
@section('breadcrumb', 'Daftar Barang')

@section('extra_css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
        .page-top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
        }

        .page-top-bar h3 {
            margin: 0;
            font-size: 1.35rem;
            font-weight: 800;
            color: #6E5034;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .page-top-bar h3 i {
            color: #8A7650;
        }

        .btn-add {
            background: linear-gradient(135deg, #8A7650 0%, #6E5034 100%);
            color: white !important;
            padding: 12px 24px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            text-decoration: none !important;
            font-weight: 700;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(138, 118, 80, 0.2);
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-add:hover {
            background: linear-gradient(135deg, #6E5034 0%, #4D3724 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(138, 118, 80, 0.35);
            color: white !important;
        }

        /* ---- Product Card Grid ---- */
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 24px;
        }

        .product-card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(138, 118, 80, 0.06);
            border: 1px solid rgba(219, 206, 165, 0.35);
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 35px rgba(138, 118, 80, 0.14);
        }

        .product-card-img {
            width: 100%;
            height: 200px;
            overflow: hidden;
            background: #f8f6f1;
            position: relative;
        }

        .product-card-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }

        .product-card:hover .product-card-img img {
            transform: scale(1.05);
        }

        .product-card-img .no-img {
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #DBCEA5;
            font-size: 0.9rem;
            font-weight: 600;
            gap: 8px;
        }

        .product-card-img .no-img i {
            font-size: 2.5rem;
        }

        .product-card-body {
            padding: 20px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .product-card-name {
            font-size: 1.1rem;
            font-weight: 800;
            color: #6E5034;
            margin-bottom: 8px;
            line-height: 1.3;
        }

        .product-card-price {
            font-size: 1.15rem;
            font-weight: 700;
            color: #8A7650;
            margin-bottom: 18px;
        }

        .product-card-actions {
            display: flex;
            gap: 10px;
            margin-top: auto;
            border-top: 1px solid rgba(219, 206, 165, 0.25);
            padding-top: 16px;
        }

        .card-action-btn {
            flex: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 10px 8px;
            border-radius: 10px;
            cursor: pointer;
            font-size: 0.82rem;
            font-weight: 700;
            text-decoration: none !important;
            transition: all 0.25s ease;
            border: 1.5px solid transparent;
        }

        .card-btn-edit {
            background: #FFF8E1;
            color: #B45309;
            border-color: #FDE68A;
        }

        .card-btn-edit:hover {
            background: #F59E0B;
            color: #fff;
            border-color: #F59E0B;
            transform: translateY(-1px);
        }

        .card-btn-variant {
            background: #EDE9FE;
            color: #6D28D9;
            border-color: #C4B5FD;
        }

        .card-btn-variant:hover {
            background: #7C3AED;
            color: #fff;
            border-color: #7C3AED;
            transform: translateY(-1px);
        }

        .card-btn-delete {
            background: #FEE2E2;
            color: #B91C1C;
            border-color: #FECACA;
        }

        .card-btn-delete:hover {
            background: #EF4444;
            color: #fff;
            border-color: #EF4444;
            transform: translateY(-1px);
        }

        .alert {
            padding: 15px 25px;
            border-radius: 12px;
            margin-bottom: 25px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .empty-products {
            text-align: center;
            padding: 80px 20px;
            color: #8A7650;
            background: #fcfbf9;
            border-radius: 16px;
            border: 2px dashed #DBCEA5;
        }

        .empty-products i {
            font-size: 4rem;
            color: #DBCEA5;
            margin-bottom: 18px;
        }

        .empty-products p {
            font-size: 1.15rem;
            font-weight: 700;
            margin: 0;
        }

        @media (max-width: 768px) {
            .product-grid {
                grid-template-columns: 1fr;
            }

            .page-top-bar {
                flex-direction: column;
                align-items: stretch;
                gap: 16px;
            }

            .btn-add {
                justify-content: center;
            }
        }
    </style>
@endsection

@section('content')
    <div class="page-top-bar">
        <h3><i class="fas fa-boxes"></i> Daftar Barang</h3>
        <a href="{{ route('admin.daftar-barang.create') }}" class="btn-add">
            <i class="fas fa-plus-circle"></i> Tambah Jenis Barang
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            <i class="fas fa-check-circle" style="font-size: 1.2rem;"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if ($products->count() > 0)
        <div class="product-grid">
            @foreach ($products as $product)
                <div class="product-card">
                    <div class="product-card-img">
                        @if ($product->image)
                            <img src="{{ asset($product->image) }}" alt="{{ $product->name }}">
                        @else
                            <div class="no-img">
                                <i class="fas fa-image"></i>
                                <span>Tanpa Gambar</span>
                            </div>
                        @endif
                    </div>
                    <div class="product-card-body">
                        <div class="product-card-name">{{ $product->name }}</div>
                        <div class="product-card-price">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                        <div class="product-card-actions">
                            <a href="{{ route('admin.daftar-barang.edit', $product->id) }}" class="card-action-btn card-btn-edit">
                                <i class="fas fa-pen"></i> Edit
                            </a>
                            <a href="{{ route('admin.barang.details.index', $product->id) }}" class="card-action-btn card-btn-variant">
                                <i class="fas fa-layer-group"></i> Varian
                            </a>
                            <form action="{{ route('admin.daftar-barang.destroy', $product->id) }}" method="POST" style="flex: 1; display: flex;" onsubmit="return confirm('Yakin hapus barang ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="card-action-btn card-btn-delete" style="width: 100%;">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="empty-products">
            <i class="fas fa-box-open"></i>
            <p>Belum ada produk yang terdaftar.</p>
        </div>
    @endif
@endsection
