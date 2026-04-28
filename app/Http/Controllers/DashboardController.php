<?php

namespace App\Http\Controllers;

use App\Models\Kategori; // Pastikan huruf kapital sesuai nama file model
use App\Models\Produk;
use App\Models\StokGudang;
use App\Models\Suplayer;
use Carbon\Carbon;


class DashboardController extends Controller
{
    public function index() 
    {
        return view('dashboard');
    }

    public function indextransaksi() 
    {
        // 1. Data Statistik Dasar
        $totalProduk    = Produk::all()->count();
        $totalKategori  = Kategori::all()->count();
        $totalSuplayer  = Suplayer::all()->count();
        $totalStok      = StokGudang::sum('stok_sekarang');

        // 2. Perhitungan Kapasitas Gudang
        $kapasitasGudang = 500;
        $persentaseStok  = ($totalStok / $kapasitasGudang) * 100;

        // 3. Logika Waktu Update Terakhir (Stok atau Produk)
        $stokTime   = StokGudang::latest('updated_at')->value('updated_at');
        $produkTime = Produk::latest('updated_at')->value('updated_at');
        
        $lastUpdate  = max($stokTime, $produkTime);
        $updateWaktu = $lastUpdate ? Carbon::parse($lastUpdate)->diffForHumans() : 'Belum ada aktivitas';

        // 4. Data List/Tabel
        $suplayerTerbaru = Suplayer::with('kategori')->latest()->take(5)->get(); 
        $kat             = Kategori::all();
        $suplayer        = Suplayer::all();

        return view('transaksi', compact(
            'totalProduk', 
            'totalKategori', 
            'totalSuplayer',
            'totalStok',
            'persentaseStok',
            'updateWaktu',
            'lastUpdate',
            'suplayerTerbaru',
            'suplayer',
            'kat'
        ));   
    }
}