<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    protected $guarded = ['id'];

    public function user()
    {
        // Relasi: Setiap log pasti milik seorang User
        return $this->belongsTo(User::class);
    }
    
    public function getDetailsAttribute()
    {
    $data = json_decode($this->after);
    if (!$data) return null;

    // Cek apakah id_produk dan lokasi_id ada di dalam JSON
    $idProduk = $data->id_produk ?? null;
    $idLokasi = $data->lokasi_id ?? null;

    $namaProduk = $idProduk ? (Produk::query()->find($idProduk)?->nama_produk ?? 'Produk Tidak Ditemukan') : 'N/A';
    $namaLokasi = $idLokasi ? (LokasiGudang::query()->find($idLokasi)?->nama_lokasi ?? 'Lokasi Tidak Ditemukan') : 'N/A';

    return (object) [
        'produk' => $namaProduk,
        'stok'   => $data->stok_sekarang ?? 0,
        'lokasi' => $namaLokasi
    ];
    }
}
