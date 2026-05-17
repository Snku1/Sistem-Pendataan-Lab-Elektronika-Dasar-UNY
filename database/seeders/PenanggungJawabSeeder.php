<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PenanggungJawab;

class PenanggungJawabSeeder extends Seeder
{
    public function run()
    {
        PenanggungJawab::create([
            'nama_pj' => 'Dr. Dura Umri Rochayati, M.T.',
            'no_kontak' => '081578000714',  // nomor dari baris pertama gambar
            'email' => 'umi@uny.ac.id',
        ]);
    }
}