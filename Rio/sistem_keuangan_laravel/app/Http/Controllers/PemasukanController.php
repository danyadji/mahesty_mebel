<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pesanan;

class PemasukanController extends Controller
{
    public function index()
    {
        $pesanan = Pesanan::orderBy('id', 'desc')->get();
        return view('pemasukan.index', compact('pesanan'));
    }
}
