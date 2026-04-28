<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Suplayer extends Model
{
    //inisialisasi tabel produk
    protected $table ='suplayers';

    //inisialisasi primary key dalam tabel
    protected $primaryKey = 'id_supplier';
    
    //inisialisasi data yang tidak boleh di isi dalam tabel
    protected $guarded = ['id_supplier'];
    // public $timestamps = false;


    public function kategori()
    {
        return $this->belongsTo(kategori::class, 'id_kategori'); 
    }

    public function produks()
    {
        return $this->hasMany(Produk::class, 'id_produk');
    }   

}