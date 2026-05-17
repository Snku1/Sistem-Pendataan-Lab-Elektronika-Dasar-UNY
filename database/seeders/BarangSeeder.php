<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Barang;
use App\Models\Lokasi;
use App\Models\Semester;

class BarangSeeder extends Seeder
{
    public function run()
    {
        // Ambil lokasi pertama (pastikan sudah ada, misal dari LokasiSeeder)
        $lokasi = Lokasi::first();

        // Ambil semester aktif (atau buat jika belum ada)
        $semester = Semester::where('is_active', true)->first();
        $semesterId = $semester ? $semester->id_semester : null;

        $barangList = [
            [
                'kode_barang' => 'EL001',
                'nama_barang' => 'Power Supply DC',
                'merk' => 'Teknik Consollete',
                'deskripsi' => 'Seri TK2862',
                'kapasitas' => '2 pengguna / alat',
                'stok' => 4,
                'jumlah_baik' => 2,
                'jumlah_rusak' => 2,
                'jumlah_hilang' => 0,
                'keterangan' => 'Lab Elektronika Dasar, DPTEI, FT UNY. 2 unit Power supply tidak dapat digunakan.',
            ],
            [
                'kode_barang' => 'EL002',
                'nama_barang' => 'Step down Transformer',
                'merk' => 'ERA',
                'deskripsi' => '1 max 5A',
                'kapasitas' => '2 pengguna / alat',
                'stok' => 2,
                'jumlah_baik' => 2,
                'jumlah_rusak' => 0,
                'jumlah_hilang' => 0,
                'keterangan' => 'Lab Elektronika Dasar, DPTEI, FT UNY.',
            ],
            [
                'kode_barang' => 'EL003',
                'nama_barang' => 'Step down Transformer',
                'merk' => 'ERA',
                'deskripsi' => '1 max 3A',
                'kapasitas' => '2 pengguna / alat',
                'stok' => 4,
                'jumlah_baik' => 4,
                'jumlah_rusak' => 0,
                'jumlah_hilang' => 0,
                'keterangan' => 'Lab Elektronika Dasar, DPTEI, FT UNY.',
            ],
            [
                'kode_barang' => 'EL004',
                'nama_barang' => 'Osiloscop',
                'merk' => 'Hantek',
                'deskripsi' => 'seri DSO5102P',
                'kapasitas' => '2 pengguna / alat',
                'stok' => 6,
                'jumlah_baik' => 6,
                'jumlah_rusak' => 0,
                'jumlah_hilang' => 0,
                'keterangan' => 'Lab Elektronika Dasar, DPTEI, FT UNY.',
            ],
            [
                'kode_barang' => 'EL005',
                'nama_barang' => 'Osiloscop',
                'merk' => 'Instek',
                'deskripsi' => 'seri GOS-622G',
                'kapasitas' => '2 pengguna / alat',
                'stok' => 3,
                'jumlah_baik' => 2,
                'jumlah_rusak' => 1,
                'jumlah_hilang' => 0,
                'keterangan' => 'Lab Elektronika Dasar. DPTEI, FT UNY. 1 unit tidak dapat digunakan.',
            ],
            [
                'kode_barang' => 'EL006',
                'nama_barang' => 'Osiloscop',
                'merk' => 'TRIO',
                'deskripsi' => 'CS-1562A. 10MHz',
                'kapasitas' => '2 pengguna / alat',
                'stok' => 7,
                'jumlah_baik' => 0,
                'jumlah_rusak' => 7,
                'jumlah_hilang' => 0,
                'keterangan' => 'Lab Elektronika Dasar. DPTEI, FT UNY. Kondisi kurang baik.',
            ],
            [
                'kode_barang' => 'EL007',
                'nama_barang' => 'AFG',
                'merk' => 'Instek',
                'deskripsi' => 'GW Instek SFG2104',
                'kapasitas' => '2 pengguna / alat',
                'stok' => 3,
                'jumlah_baik' => 3,
                'jumlah_rusak' => 0,
                'jumlah_hilang' => 0,
                'keterangan' => 'Lab Elektronika Dasar, DPTEI, FT UNY.',
            ],
            [
                'kode_barang' => 'EL008',
                'nama_barang' => 'Audio Generator',
                'merk' => 'Aditeg',
                'deskripsi' => 'AG809 up to 10kHz',
                'kapasitas' => '2 pengguna / alat',
                'stok' => 1,
                'jumlah_baik' => 1,
                'jumlah_rusak' => 0,
                'jumlah_hilang' => 0,
                'keterangan' => 'Lab Elektronika Dasar, DPTEI, FT UNY.',
            ],
            [
                'kode_barang' => 'EL009',
                'nama_barang' => 'Multimeter Analog',
                'merk' => 'Sanwa',
                'deskripsi' => 'seri YX360TRX',
                'kapasitas' => '1 pengguna / alat',
                'stok' => 10,
                'jumlah_baik' => 6,
                'jumlah_rusak' => 4,
                'jumlah_hilang' => 0,
                'keterangan' => 'Lab Elektronika Dasar. DPTEI, FT UNY. 4 unit tidak bisa digunakan secara maksimal.',
            ],
            [
                'kode_barang' => 'EL010',
                'nama_barang' => 'Multimeter Digital',
                'merk' => 'Sanwa',
                'deskripsi' => 'seri CD800a 4000 count',
                'kapasitas' => '1 pengguna / alat',
                'stok' => 3,
                'jumlah_baik' => 3,
                'jumlah_rusak' => 0,
                'jumlah_hilang' => 0,
                'keterangan' => 'Lab Elektronika Dasar, DPTEI, FT UNY.',
            ],
            [
                'kode_barang' => 'EL011',
                'nama_barang' => 'Multimeter Digital + Kit',
                'merk' => 'Taffware',
                'deskripsi' => 'Toolset electronics with digital multimeter. multimeter seri UK830LN',
                'kapasitas' => '1 pengguna / alat',
                'stok' => 2,
                'jumlah_baik' => 1,
                'jumlah_rusak' => 1,
                'jumlah_hilang' => 0,
                'keterangan' => 'Lab Elektronika Dasar. DPTEI, FT UNY. 1 unit rusak.',
            ],
            [
                'kode_barang' => 'EL012',
                'nama_barang' => 'Ammeter (mA)',
                'merk' => 'Shinohara',
                'deskripsi' => 'ED107',
                'kapasitas' => '1 pengguna / alat',
                'stok' => 4,
                'jumlah_baik' => 4,
                'jumlah_rusak' => 0,
                'jumlah_hilang' => 0,
                'keterangan' => 'Lab Elektronika Dasar, DPTEI, FT UNY.',
            ],
            [
                'kode_barang' => 'EL013',
                'nama_barang' => 'Ammeter (mA)',
                'merk' => 'Yokogawa',
                'deskripsi' => 'up to 30 mA',
                'kapasitas' => '1 pengguna / alat',
                'stok' => 12,
                'jumlah_baik' => 12,
                'jumlah_rusak' => 0,
                'jumlah_hilang' => 0,
                'keterangan' => 'Lab Elektronika Dasar, DPTEI, FT UNY.',
            ],
            [
                'kode_barang' => 'EL014',
                'nama_barang' => 'Voltmeter DC',
                'merk' => 'Yagami',
                'deskripsi' => 'up to 300V',
                'kapasitas' => '1 pengguna / alat',
                'stok' => 7,
                'jumlah_baik' => 7,
                'jumlah_rusak' => 0,
                'jumlah_hilang' => 0,
                'keterangan' => 'Lab Elektronika Dasar, DPTEI, FT UNY.',
            ],
            [
                'kode_barang' => 'EL015',
                'nama_barang' => 'Micrometer DC',
                'merk' => 'Yagami',
                'deskripsi' => 'up to 100 microVolt',
                'kapasitas' => '1 pengguna / alat',
                'stok' => 7,
                'jumlah_baik' => 7,
                'jumlah_rusak' => 0,
                'jumlah_hilang' => 0,
                'keterangan' => 'Lab Elektronika Dasar, DPTEI, FT UNY.',
            ],
            [
                'kode_barang' => 'EL016',
                'nama_barang' => 'Galvano meter',
                'merk' => 'Yagami',
                'deskripsi' => 'GV-1',
                'kapasitas' => '2 pengguna / alat',
                'stok' => 4,
                'jumlah_baik' => 0,
                'jumlah_rusak' => 4,
                'jumlah_hilang' => 0,
                'keterangan' => 'Lab Elektronika Dasar. DPTEI, FT UNY. Akurasi pengukuran kurang maksimal.',
            ],
            [
                'kode_barang' => 'EL017',
                'nama_barang' => 'Setrika PCB',
                'merk' => 'Philips',
                'deskripsi' => "Dry Iron Classic.\r\nHD117/99 \r\n350W, 220V, 50-60",
                'kapasitas' => '5 pengguna / alat',
                'stok' => 4,
                'jumlah_baik' => 4,
                'jumlah_rusak' => 0,
                'jumlah_hilang' => 0,
                'keterangan' => 'Lab Elektronika Dasar, DPTEI, FT UNY.',
            ],
            [
                'kode_barang' => 'EL018',
                'nama_barang' => 'Gerjaji tangan',
                'merk' => 'INGCO',
                'deskripsi' => "seri HHFS3068\r\nBi-metal blade \r\n300mm 24TPI",
                'kapasitas' => '2 pengguna / alat',
                'stok' => 6,
                'jumlah_baik' => 6,
                'jumlah_rusak' => 0,
                'jumlah_hilang' => 0,
                'keterangan' => 'Lab Elektronika Dasar, DPTEI, FT UNY.',
            ],
        ];

        foreach ($barangList as $barang) {
            $barang['id_lokasi'] = $lokasi->id_lokasi;
            $barang['id_semester'] = $semesterId;
            // Gunakan updateOrCreate agar tidak duplikat jika dijalankan ulang
            Barang::updateOrCreate(
                ['kode_barang' => $barang['kode_barang']],
                $barang
            );
        }
    }
}