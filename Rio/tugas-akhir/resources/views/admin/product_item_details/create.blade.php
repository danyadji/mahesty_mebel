@extends('layouts.admin')

@section('page_title', 'Tambah Detail Produk')
@section('breadcrumb', 'Barang / Detail / Tambah')

@section('content')
    <div class="data-card" style="background: white; border-radius: 12px; box-shadow: 0 5px 20px rgba(138, 118, 80, 0.15); overflow: hidden; border: 1px solid rgba(219, 206, 165, 0.5); margin: 0 auto; max-width: 800px;">
        <div class="data-header" style="background: #8A7650; color: #ffffff; padding: 25px 35px;">
            <h3 class="data-title" style="margin: 0; font-size: 1.4rem; font-weight: 700; color: #ffffff;"><i class="fas fa-plus-circle"></i> Tambah Varian untuk: {{ $barang->name }}</h3>
        </div>

        <div style="padding: 35px;">
            <form action="{{ route('admin.barang.details.store', $barang->id) }}" method="POST">
                @csrf
                @include('admin.product_item_details._form')
            </form>
        </div>
    </div>
@endsection
