<?php

namespace App\Http\Controllers;

use App\Models\kategori;
use App\Models\Produk;
use App\Models\Suplayer;
use Illuminate\Http\Request;

class SuplayerController extends Controller
{
    public function indexsuplayer ()
    {
        $suplayer= Suplayer::all();
        return view ('pages.suplayer.showSuplayer', compact('suplayer'));
    }

    public function create ()
    {
        $kategori = kategori::all();
        return view('pages.suplayer.addSuplayer', compact('kategori'));
    }

    public function store(Request $request)
    {
        
        $request->validate([
            'nama'         => 'required',
            'profile'      => 'required',
            'id_kategori'  => 'required',
            'email'        => 'required|email',
            'alamat'       => 'required',
            'nama_perusahaan' =>'required',
            'no_telpon'    => 'required|numeric',
            'photo'        => 'required',
        ],[
            'nama.required'         => 'Nama lengkap wajib di isi',
            'profile.required'      => 'Profile Supplier wajib di isi',
            'email.required'        => 'email wajib di isi',
            'email.email'           => 'mohon isi format email yang benar',
            'alamat.required'       => 'Alamat wajib di isi',
            'nama_perusahaan.required' => 'Nama Perusahaan wajib di isi',
            'no_telpon.required'    => 'Tidak boleh kosong',
            'no_telpon.numeric'     => 'Perhatikan, no telpon hanya boleh angka',
            'photo.required'        => 'Foto wajib di lampirkan',     
        ]);

            $nama_file = null;

            if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            // Membuat nama unik
            $nama_file = time() . "_" . $file->getClientOriginalName();
        
            // Simpan file HANYA jika file ada
            $file->storeAs('photo', $nama_file, 'public');
            }
            //parameter 'public' sebagai disk tujuan local
            $file->storeAs('photo', $nama_file, 'public'); 
       
        Suplayer::Create([
            'nama'            => $request->nama,
            'profile'         => $request->profile,
            'id_kategori'     => $request->id_kategori,
            'email'           => $request->email,
            'alamat'          => $request->alamat,
            'nama_perusahaan' => $request->nama_perusahaan,
            'no_telpon'       => $request->no_telpon,
            'tipe_supplier'   => $request->tipe_supplier,
            'photo'           => $nama_file,
        ]);

        return redirect('/supplier')->with('success', 'Data berhasil ditambahkan');
    
    }

    public function showsupplier($id)
    {
        $suplay = Suplayer::with('produks')->findOrFail($id);
        return view('pages.suplayer.detailSuplayer', compact('suplay'));
    }

    public function edit($id)
    {
        $suplay = Suplayer::findOrFail($id);
        return view('pages.suplayer.editSuplayer', compact('suplay'));

    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama'            => 'required',
            'email'           => 'email',
            'alamat'          => 'required',
            'nama_perusahaan' => 'required',
            'no_telpon'       => 'numeric',
            'profile'         => 'required',
        ],[
            'nama.required'            => 'Nama lengkap supplier wajib di isi',
            'email.email'              => 'Mohon isi format email yang benar',
            'alamat.required'          => 'Alamat wajib di isi', 
            'nama_perusahaan.required' => 'Nama Perusahaan wajib di isi',
            'no_telpon.required'       => 'nomor telpon wajib angka',
            'profile.required'         => 'Profile Singkat Supplier wajib di isi'
        ]);

        $suplay = Suplayer::findOrFail($id);
        $updateData = [
            'nama'            => $request->nama,
            'email'           => $request->email,
            'alamat'          => $request->alamat,
            'nama_perusahaan' => $request->nama_perusahaan,
            'no_telpon'       => $request->no_telpon,
            'profile'         => $request->profile,
        ];
        if ($request->hasFile('photo')) {
        // Hapus file lama jika ada
        if ($suplay->photo) {
            \Illuminate\Support\Facades\Storage::delete('public/photo/' . $suplay->photo);
        }

        // Upload file baru
        $file = $request->file('photo');
        $nama_file = time() . "_" . $file->getClientOriginalName();
        $file->storeAs('public/photo', $nama_file);
        
        // Masukkan nama file baru ke array update
        $updateData['photo'] = $nama_file;
    }
        $suplay->update($updateData)
        ;

        return redirect('supplier')->with('success', 'Data berhasil di Update !!');
    }

    public function destroy($id)
    {
         suplayer::findOrFail($id)->delete();
         return redirect('/supplier')->with('success','Data Berhasil dihapus !!');
    }
}
