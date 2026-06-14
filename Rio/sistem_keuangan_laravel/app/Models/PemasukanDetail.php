<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PemasukanDetail extends Model
{
    use HasFactory;

    protected $table = 'pemasukan_detail';
    protected $primaryKey = 'id_pemasukan_detail';
    protected $fillable = [
        'id_pemasukan', 'nama_barang', 'jumlah_barang', 
        'harga_satuan', 'total_harga'
    ];

    public function pemasukan()
    {
        return $this->belongsTo(Pemasukan::class, 'id_pemasukan', 'id_pemasukan');
    }
}
