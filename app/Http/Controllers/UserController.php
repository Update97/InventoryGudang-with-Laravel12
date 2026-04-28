<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function index() 
    {
       $users = User::all();
       return view('pages.user.show',compact('users')); 
    }

    public function show($id)
    {
        $user = User::findOrFail($id);
        return view('pages.user.detail', compact('user'));
    }

    public function create()
    {
        $roles = ['admin', 'staff', 'customer'];
        $users = User::all();
        return view('pages.user.add', compact('users', 'roles'));
    }
    
    public function store(Request $request)
    {
    $request->validate([
        'name'      => 'required',
        'email'     => 'required|unique:users',
        'photo'     => 'nullable|image|max:2048',
        'alamat'    => 'required',
        'no_telpon' => 'required|numeric',
        'role'      => 'required|in:admin,staff,customer', // Pastikan role sesuai list
        'password'  => 'required|min:8'
    ]);

    // Hanya Admin yang bisa bikin Admin lain
    if ($request->role == 'admin' && Auth::user()->role != 'admin') {
        return back()->with('error', 'Anda tidak diizinkan membuat user Admin!');
    }
    // Logika Upload Foto (Jika ada)
    $photoPath = null;
    if ($request->hasFile('photo')) {
        // Menyimpan dengan nama unik di folder public/photos
        $photoPath = $request->file('photo')->store('photos', 'public');
    }

    // 3. Simpan data
    User::create([
        'name'      => $request->name,
        'email'     => $request->email,
        'photo'     => $photoPath,
        'alamat'    => $request->alamat,
        'no_telpon' => $request->no_telpon,
        'role'      => $request->role,
        'status'    => 'active',
        'password'  => bcrypt($request->password),
    ]);

    return redirect()->route('user.index')->with('success', 'User berhasil ditambahkan');
    }

    public function edit($id)
    {
        $roles = ['admin', 'staff', 'customer'];
        $users = User::findOrFail($id);
        return view('pages.user.edit', compact('users', 'roles'));
    }

    public function update(Request $request, $id)
    {
        $roles = ['admin', 'staff', 'customer'];
        $users = User::findOrFail($id);

        $request->validate([
            'name'      => 'required',
            'email'     => 'required|unique:users,email,' . $users->id, $roles,
            'photo'     => 'nullable|image|max:2048',
            'alamat'    => 'required',
            'no_telpon' => 'required|numeric',
            'role'      => 'required|in:admin,staff,customer',
        ]);

        // Logika Upload Foto
        if ($request->hasFile('photo')) {
            // Hapus foto lama jika ada
            if ($users->photo) {
                Storage::disk('public')->delete($users->photo);
            }
            // Simpan foto baru ke folder public/photos
            $users->photo = $request->file('photo')->store('photos', 'public');
        }

        // Update data
        $users->update([
            'name'      => $request->name,
            'email'     => $request->email,
            'photo'     => $users->photo,
            'alamat'    => $request->alamat,
            'no_telpon' => $request->no_telpon,
            'role'      => $request->role,
        ]);

        return redirect()->route('user.index')->with('success', 'User berhasil diperbarui');
    }

    public function destroy($id)
    {
         User::findOrFail($id)->delete();
         return redirect('/user')->with('success','Data Berhasil dihapus !!');
    }
}
