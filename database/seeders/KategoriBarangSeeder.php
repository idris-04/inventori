<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\KategoriBarang;

class KategoriBarangSeeder extends Seeder
{
    public function run()
    {
        $kategoris = [
            'Lemari',
            'Kursi',
            'Elektronik',
            'Medis lainnya',
            'Alat Kedokteran',
            'Papan Pengumuman',
            'Timbangan',
            'Peralatan Cetak',
            'Alat Transportasi',
            'Dental Unit'
        ];

        foreach ($kategoris as $nama) {
            KategoriBarang::create(['nama_kategori' => $nama]);
        }
    }
}
