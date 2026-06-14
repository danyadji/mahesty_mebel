<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengeluaran extends Model
{
    use HasFactory;

    protected $table = 'pengeluaran';
    protected $primaryKey = 'id_pengeluaran';

    protected $fillable = [
        'tanggal_pengeluaran', 
        'Jumlah', 
        'id_sumber', 
        'id_admin',
        'tgl_pengeluaran', // Supaya controller lama tetap bisa menginput lewat request
        'jumlah'           // Supaya controller lama tetap bisa menginput lewat request
    ];

    // Accessor & Mutator untuk tgl_pengeluaran -> tanggal_pengeluaran
    public function getTglPengeluaranAttribute()
    {
        return $this->attributes['tanggal_pengeluaran'] ?? null;
    }

    public function setTglPengeluaranAttribute($value)
    {
        $this->attributes['tanggal_pengeluaran'] = $value;
    }

    // Accessor & Mutator untuk jumlah -> Jumlah
    public function getJumlahAttribute()
    {
        return $this->attributes['Jumlah'] ?? null;
    }

    public function setJumlahAttribute($value)
    {
        $this->attributes['Jumlah'] = $value;
    }

    public function sumber()
    {
        return $this->belongsTo(Sumber::class, 'id_sumber', 'id_sumber');
    }

    public function details()
    {
        return $this->hasMany(PengeluaranDetail::class, 'id_pengeluaran', 'id_pengeluaran');
    }
}
