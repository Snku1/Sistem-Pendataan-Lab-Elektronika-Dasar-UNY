<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Barang;
use App\Models\PenanggungJawab;
use Illuminate\Support\Facades\DB;

class BarangPenanggungJawabSeeder extends Seeder
{
    public function run()
    {
        $barangs = Barang::all();
        $pj = PenanggungJawab::where('email', 'umi@uny.ac.id')->first();

        foreach ($barangs as $barang) {
            DB::table('barang_penanggungjawab')->insert([
                'id_barang' => $barang->id_barang,
                'id_pj' => $pj->id_pj,
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }
    }
}