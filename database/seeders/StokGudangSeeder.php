<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StokGudangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $produks = \App\Models\Produk::all();
    foreach ($produks as $p) {
        \App\Models\StokGudang::create([
            'id_produk' => $p->id_produk,
            'stok_sekarang' => 5, // atau isi angka dummy
            'stok_minimum' => 5,
            'lokasi_gudang' => 'Gudang A1'
        ]);
    }
    }
}
