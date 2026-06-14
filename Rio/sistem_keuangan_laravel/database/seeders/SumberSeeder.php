<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Sumber;

class SumberSeeder extends Seeder
{
    public function run(): void
    {
        $sumberList = ['Gaji', 'Bahan baku', 'Operasional', 'Uang darurat'];
        
        foreach ($sumberList as $nama) {
            Sumber::firstOrCreate(['nama' => $nama]);
        }
    }
}
