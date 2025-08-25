<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kategori;

class KategoriSeeder extends Seeder
{
    public function run()
    {
        $kategoris = [
            ['nama_kategori' => 'Elektronik'],
            ['nama_kategori' => 'Alat Tulis'],
            ['nama_kategori' => 'Perabotan'],
            ['nama_kategori' => 'Komputer'],
            ['nama_kategori' => 'Bahan Bangunan'],
        ];

        foreach ($kategoris as $kategori) {
            Kategori::create($kategori);
        }
    }
}
