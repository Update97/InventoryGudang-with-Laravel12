<?php

namespace App\Http\Controllers;

use App\Models\LokasiGudang;
use App\Models\Produk;
use App\Models\StokGudang;
use App\Traits\LogActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class StokGudangController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->keyword;
        $lokasis = LokasiGudang::all();
        // $stok = StokGudang::with('produk')->get();
        $stok = StokGudang::with('produk') // Load relasi produk
        ->when($search, function($query, $search) {
            // Gunakan whereHas untuk mencari nama_produk di tabel produks
            return $query->whereHas('produk', function($q) use ($search) {
                $q->where('nama_produk', 'like', "%{$search}%");
            });
        })
        ->get();
        return view('pages.gudang.show', compact('stok', 'lokasis'));
    }

    public function create()
    {
        $produk = Produk::all();
        $lokasis = LokasiGudang::all();
        return view('pages.gudang.add', compact('produk', 'lokasis'));
    }

    use LogActivity;
    public function store(Request $request)
    {
        
        // Ini akan menampilkan pesan error aslinya jika terjadi kegagalan
        try {
        $validated = $request->validate([
            'id_produk' => 'required',
            'stok_sekarang' => 'required|integer',
            // Pastikan 'lokasi_id' dikirim dari form, bukan 'lokasi_gudang' lagi
            'lokasi_id' => 'required|exists:lokasi_gudangs,id',
        ]);

        // Gunakan satu perintah saja untuk simpan/update
        $stok = StokGudang::updateOrCreate(
            ['id_produk' => $validated['id_produk']],
            [
                'stok_sekarang' => $validated['stok_sekarang'],
                'lokasi_id' => $validated['lokasi_id'],
            ]
        );

        $this->recordLog(
            'Simpan Stok',
            'Berhasil menyimpan stok produk ID: ' . $stok->id_produk . ' di lokasi ID: ' . $stok->lokasi_id,
            null,
            $stok
        );

        return redirect('/gudang')->with('success', 'Data berhasil disimpan!');

    } catch (\Exception $e) {
        // PENTING: Jika terjadi error, tampilkan pesannya agar tidak blank page
        return back()->withInput()->with('error', 'Gagal menyimpan: ' . $e->getMessage());
    }
    }

    public function edit($id)
    {
        $stok = StokGudang::findOrFail($id);
        $lokasis = \App\Models\LokasiGudang::all();
        $produk = Produk::all();
        return view('pages.gudang.edit', compact('stok', 'produk', 'lokasis'));
    }

    public function update(Request $request, $id)
    {
    $stok = StokGudang::findOrFail($id);

    // 1. Simpan data asli ke variabel sebelum di-update
    $dataLama = $stok->toArray(); 

    // 2. Lakukan update data
    $stok->update([
        'stok_sekarang' => $request->stok_sekarang,
        'lokasi_id' => $request->lokasi_id,
    ]);

    // 3. Catat ke Audit Log dengan data "Sebelum" dan "Sesudah"
    $this->recordLog(
        'Update Stok', 
        'Mengubah stok produk ID: ' . $stok->id_produk,
        $dataLama, // Masuk ke kolom 'before'
        $stok      // Masuk ke kolom 'after'
    );

    return redirect('/gudang')->with('success', 'Data berhasil diperbarui!');
    }

    public function destroy($id)
    {
    // 1. Cari data berdasarkan Model yang benar (StokGudang)
    $stok = StokGudang::findOrFail($id);
    
    // 2. Simpan data ke array sebelum dihapus untuk keperluan Audit Log
    $dataLama = $stok->toArray();

    // 3. Hapus data
    $stok->delete();

    // 4. Catat ke Log (Gunakan $dataLama di kolom 'before', dan null di 'after')
    $this->recordLog(
        'Hapus Stok', 
        'Menghapus data stok ID: ' . $id, 
        $dataLama, 
        null
    );

    return redirect('/gudang')->with('success', 'Data berhasil dihapus!');
    }
}
