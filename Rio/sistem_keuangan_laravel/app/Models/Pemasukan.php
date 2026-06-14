<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pemasukan extends Model
{
    use HasFactory;

    protected $table = 'pemasukan';
    protected $primaryKey = 'id_pemasukan';
    protected $fillable = [
        'tgl_pemasukan', 'jumlah', 'id_sumber', 'nama_barang', 
        'harga_barang', 'total', 'no_nota', 'nama_pembeli', 
        'file_nota', 'file_hash'
    ];

    public function sumber()
    {
        return $this->belongsTo(Sumber::class, 'id_sumber', 'id_sumber');
    }

    public function details()
    {
        return $this->hasMany(PemasukanDetail::class, 'id_pemasukan', 'id_pemasukan');
    }
}
