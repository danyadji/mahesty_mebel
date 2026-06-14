<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    use HasFactory;

    protected $table = 'pesanan';
    protected $primaryKey = 'id';

    protected $fillable = [
        'total', 'status', 'payment_status', 'payment_method', 'file_nota'
    ];

    // Accessor untuk id_pesanan -> id (agar view dan code lama tetap bekerja)
    public function getIdPesananAttribute()
    {
        return $this->attributes['id'] ?? null;
    }
}
