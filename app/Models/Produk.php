<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    //inisialisasi tabel produk
    protected $table ='produks';
    protected $primaryKey = 'id_produk';
    protected $guarded = ['id_produk'];

    protected static function boot()
    {
        parent::boot();

        // Event 'creating' dipicu sesaat sebelum data disimpan ke database
        static::creating(function ($product) {
            // Ambil produk terakhir berdasarkan kode_produk terbesar
            $lastProduct = self::orderBy('kode_produk', 'desc')->first();

            // Ambil angka setelah huruf 'A', jika belum ada data mulai dari 0
            // substr($string, 1) membuang karakter pertama ('A')
            $lastNumber = $lastProduct ? (int) substr($lastProduct->kode_produk, 1) : 0;

            // Set kode_produk baru (Contoh: A001, A002, dst)
            $product->kode_produk = 'A' . str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
        });
    }
    public function suplayer()
    {
    return $this->belongsTo(Suplayer::class, 'suplayer_id', 'id');
    }

    public function stokGudang()
    {
        return $this->hasOne(StokGudang::class, 'id_produk', 'id_produk');
    }
}
