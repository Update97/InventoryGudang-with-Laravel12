<?php

namespace Database\Seeders;

use App\Models\LokasiGudang;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LokasiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        LokasiGudang::insert([
            ['nama_lokasi' => 'Gudang A1'],
            ['nama_lokasi' => 'Gudang A2'],
            ['nama_lokasi' => 'Gudang Utama'],
        ]);
    }
}
