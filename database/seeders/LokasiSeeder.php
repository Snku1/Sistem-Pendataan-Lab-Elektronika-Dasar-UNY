<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Lokasi;

class LokasiSeeder extends Seeder
{
    public function run()
    {
        Lokasi::create([
            'nama_lokasi' => 'Laboratorium Elektronika Dasar, DPTEI, FT UNY'
        ]);
    }
}