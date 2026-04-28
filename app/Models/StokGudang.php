<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StokGudang extends Model
{
    //inisialisasi tabel Stok
    protected $table ='stok_gudangs';

    //inisialisasi primary key dalam tabel
    protected $primaryKey = 'id';
    
    //inisialisasi data yang tidak boleh di isi dalam tabel
    protected $guarded = ['id'];
    // public $timestamps = false;
    
    public function produk()
    {
        return $this->belongsTo(Produk::class, 'id_produk', 'id_produk');
    }

    public function lokasi()
    {
    return $this->belongsTo(LokasiGudang::class, 'lokasi_id');
    }
}
