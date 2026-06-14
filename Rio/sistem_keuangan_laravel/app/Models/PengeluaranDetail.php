<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengeluaranDetail extends Model
{
    use HasFactory;

    // Menyesuaikan dengan nama tabel di db_dimas
    protected $table = 'detail_pengeluaran';
    protected $primaryKey = 'id_pengeluaran_detail';

    protected $fillable = [
        'id_pengeluaran', 
        'nama_penerima', 
        'Kehadiran', 
        'Bon', 
        'nama_bahan',
        'kehadiran', 
        'bon', 
        'keperluan', 
        'keterangan',
        'nama_karyawan'
    ];

    protected static function boot()
    {
        parent::boot();

        // Mengisi nilai default jika kolom not-null kosong saat menyimpan ke database
        static::saving(function ($model) {
            if (empty($model->nama_penerima)) {
                $model->nama_penerima = '-';
            }
            if (empty($model->nama_bahan)) {
                $model->nama_bahan = '-';
            }
            if (is_null($model->Kehadiran) || $model->Kehadiran === '') {
                $model->Kehadiran = 0;
            }
            if (empty($model->Bon)) {
                $model->Bon = 'T';
            }
        });
    }

    // Accessor & Mutator untuk kehadiran -> Kehadiran
    public function getKehadiranAttribute()
    {
        return $this->attributes['Kehadiran'] ?? null;
    }

    public function setKehadiranAttribute($value)
    {
        $this->attributes['Kehadiran'] = $value;
    }

    // Accessor & Mutator untuk bon -> Bon
    public function getBonAttribute()
    {
        return $this->attributes['Bon'] ?? null;
    }

    public function setBonAttribute($value)
    {
        $this->attributes['Bon'] = $value;
    }

    // Accessor & Mutator untuk keperluan -> nama_bahan
    public function getKeperluanAttribute()
    {
        return $this->attributes['nama_bahan'] ?? null;
    }

    public function setKeperluanAttribute($value)
    {
        $this->attributes['nama_bahan'] = $value;
    }

    // Accessor & Mutator untuk keterangan -> nama_penerima
    public function getKeteranganAttribute()
    {
        return $this->attributes['nama_penerima'] ?? null;
    }

    public function setKeteranganAttribute($value)
    {
        $this->attributes['nama_penerima'] = $value;
    }

    // Accessor & Mutator untuk nama_karyawan -> nama_penerima (dipakai di pdf.blade.php)
    public function getNamaKaryawanAttribute()
    {
        return $this->nama_penerima;
    }

    public function setNamaKaryawanAttribute($value)
    {
        $this->nama_penerima = $value;
    }

    // Accessor untuk tujuan (dipakai di pdf.blade.php)
    public function getTujuanAttribute()
    {
        return $this->pengeluaran->sumber->nama ?? '';
    }

    private function getBahanBakuData()
    {
        $decoded = json_decode($this->nama_penerima, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            return $decoded;
        }
        return null;
    }

    public function getUkuranAttribute()
    {
        $data = $this->getBahanBakuData();
        return $data['ukuran'] ?? '-';
    }

    public function getHargaSatuanAttribute()
    {
        $data = $this->getBahanBakuData();
        return $data['harga_satuan'] ?? 0;
    }

    public function getJumlahItemAttribute()
    {
        $data = $this->getBahanBakuData();
        return $data['jumlah_item'] ?? 0;
    }

    public function getTotalHargaAttribute()
    {
        $data = $this->getBahanBakuData();
        if ($data) {
            return ($data['harga_satuan'] ?? 0) * ($data['jumlah_item'] ?? 0);
        }
        return 0;
    }

    // Dummy properties untuk pdf.blade.php
    public function getHargaAttribute()
    {
        return $this->harga_satuan;
    }

    public function getQtyAttribute()
    {
        return $this->jumlah_item;
    }

    public function pengeluaran()
    {
        return $this->belongsTo(Pengeluaran::class, 'id_pengeluaran', 'id_pengeluaran');
    }
}
