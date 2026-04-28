<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SuplayerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       DB::table('suplayers')->insert([
        [
            'nama'          => 'HERRY',
            'profile'       => 'Mempunyai perusahaan supplier Elektronik dan rumah tangga terbesar di bandung, beliau mendirikan PT.ELektronikMU pada tahun 2007-kini.',
            'email'         => 'Herry@gmail.com',
            'alamat'        => 'Jakarta',
            'no_telpon'     => '081212617142',
            'photo'         =>  '',
            'id_kategori'   =>1,
            'created_at'    => now(),
        ],[
            'nama'          => 'Santi',
            'profile'       => 'Mempunyai perusahaan supplier Elektronik dan rumah tangga terbesar di bandung, beliau mendirikan PT.RumahMU pada tahun 2017-kini.',
            'email'         => 'Santi@gmail.com',
            'alamat'        => 'Jakarta',
            'no_telpon'     => '081212617141',
            'photo'         =>  '',
            'id_kategori'   =>2,
            'created_at'    => now(),
        ]        
       ]);
    }
}
