<?php

namespace App\Http\Controllers;

use App\Models\kategori;
use Illuminate\Http\Request;
use App\Models\Produk;
use App\Traits\LogActivity;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Mime\Message;

class ProdukController extends Controller
{
    public function index(Request $request){
        $toko = [
            'nama_toko'=>'INDOPOIPET',
            'alamat'=>'Poipet Kamboja',
            'type'=>'Ruko'
        ];

        $search =$request->keyword;

        $produk = produk::when($search,function($query,$search){
            return $query->where('nama_produk','like',"%{$search}%");
        },function($query){
            return $query;
        })
        ->join('kategori','produks.kategori_id','=','kategori.id_kategori')
        ->get(); // query untuk mengambil semua data yang ada di db (tb_produk)
        // $queryBuilder = DB::table('produks')->get(); //query untuk menampilkan semua data yang ada di tabel db
        // dd($data);
        return view('pages.produk.show',[
            'data_toko'=>$toko,
            'data_produk'=>$produk,
    ]);
    }
   public function create() {
    $data_kategori = kategori::all(); // Ambil data kategori untuk dropdown
    return view('pages.produk.add', compact('data_kategori'));
    }

    use LogActivity;
    public function store(Request $request){
    //validasi sebelum ke database

    $request->validate([
            'nama_produk'      => 'required|unique:produks,nama_produk|min:8',
            'harga'            => 'required|numeric',
            'kategori_id'      => 'required',
            'deskripsi_produk' => 'required',
            'gambar'           => 'nullable|image|max:2048',
        ],[
            'nama_produk.required'       =>'nama produk wajib di isi',
            'nama_produk.unique'         => 'Nama produk ini sudah digunakan, silakan gunakan nama lain atau berikan no seri berbeda.',
            'nama_produk.min'            =>'nama produk minimal 8 karakter',
            'harga.required'             =>'masukan format harga yg benar',
            'deskripsi_produk.required'  =>'Deskripsi wajib diisi',
        ]);

    // 2. Logika untuk generate kode_produk otomatis
    $lastProduct = Produk::orderBy('kode_produk', 'desc')->first();
    $lastNumber  = $lastProduct ? (int) substr($lastProduct->kode_produk, 3) : 0; 
    $nextCode    = 'A' . str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);

    // 3. Logika Upload Gambar
    $nama_file = null; // Default jika tidak ada gambar
    if ($request->hasFile('gambar')) {
        $file = $request->file('gambar');
        $nama_file = time() . "_" . $file->getClientOriginalName();
        $file->storeAs('gambar', $nama_file, 'public');
    
    
    $updateData['gambar'] = $nama_file;
    }
    $produk = Produk::create([
        'kode_produk'      => $nextCode, 
        'nama_produk'      => $request->nama_produk,
        'harga'            => $request->harga,
        'kategori_id'      => $request->kategori_id,
        'deskripsi_produk' => $request->deskripsi_produk,
        'gambar'           => $nama_file,
    ]);

    $this->recordLog(
            'Simpan Produk',
            'Berhasil menambahkan produk: ' . $produk->nama_produk,
            null,
            $produk
        );
        return redirect('/product')->with('success', 'Data behasil ditambahkan!');
        // dd('$simpan');
    }

    public function show($id) {
        //query untuk meganmbil data yang ada di db dengan eloquent ORM 
        $data = produk::findOrFail($id);
        return view('pages.produk.detail',[
            'produk'=>$data
        ]);
          
    }

//Logika untuk update data
    public function edit($id){
        $data = produk::findOrFail($id);
        $data_kategori = kategori::all();
        return view('pages.produk.edit',[
            'data'         =>$data,
            'data_kategori'=>$data_kategori
        ]);
        
    }
//Logika untuk update data
    public function update(Request $request, $id) {
    $request->validate([ //validasi data terlebih dahulu sebelum eksekusi update data
        'nama_produk'      => 'required|min:8',
        'harga'            => 'required|numeric',
        'deskripsi_produk' => 'required',
        'gambar'           => 'nullable|image|max:2048',
    ], [
        'nama_produk.min'           => 'Nama produk minimal 8 karakter',
        'nama_produk.required'      => 'Nama produk wajib diisi',
        'harga.required'            => 'Masukan format harga yang benar',
        'deskripsi_produk.required' => 'Deskripsi produk wajib diisi',
    ]);
    
    $produk = Produk::findOrFail($id);

    $dataLama = $produk->toArray();
    $updateData = [
            'nama_produk'      => $request->nama_produk,
            'harga'            => $request->harga,
            'deskripsi_produk' => $request->deskripsi_produk,
        ];
    // Cek jika ada file gambar baru yang diunggah
    if ($request->hasFile('gambar')) {
        if ($produk->gambar) {
            \Illuminate\Support\Facades\Storage::delete('public/gambar/' . $produk->gambar);
        }

        // Upload file baru
        $file = $request->file('gambar');
        $nama_file = time() . "_" . $file->getClientOriginalName();
        $file->storeAs('public/gambar', $nama_file);
        
        // Masukkan nama file baru ke array update
        $updateData['gambar'] = $nama_file;
    }

    $produk->update($updateData);

    $this->recordLog(
            'Update Produk',
            'Memperbarui data produk: ' . $produk->nama_produk,
            $dataLama,
            $produk
        );

    return redirect('product')->with('success', 'Data berhasil diupdate');
    }

     //query untuk menghapus data
    public function destroy($id)
    {
    // 1. Cari data berdasarkan Model yang benar (StokGudang)
    $produk = Produk::findOrFail($id);
    
    // 2. Simpan data ke array sebelum dihapus untuk keperluan Audit Log
    $dataLama = $produk->toArray();

    // 3. Hapus data
    $produk->delete();

    // 4. Catat ke Log (Gunakan $dataLama di kolom 'before', dan null di 'after')
    $this->recordLog(
        'Hapus Produk', 
        'Menghapus produk: ' . $produk->nama_produk, 
        $dataLama, 
        null
    );

        return redirect('/product')->with('success', 'Data berhasil dihapus!');
    }
    
}
