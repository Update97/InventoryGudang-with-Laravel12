<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class DetailprofileController extends Controller
{
    public function index()
    {   
        $user =Auth::user();
        return view('profile.Detailprofile', compact('user'));
    }

    public function show()
    {   
        $user =Auth::user();
        return view('profile.Updatepassword', compact('user'));
    }

    public function updatePassword(Request $request)
    {
    // 1. Validasi Input
    $request->validate([
        'current_password' => 'required',
        'new_password' => 'required|min:8|confirmed', // 'confirmed' otomatis cek field _confirmation
    ]);

    $user = Auth::user();

    // 2. Cek apakah password lama cocok
    if (!Hash::check($request->current_password, $user->password)) {
        return back()->withErrors(['current_password' => 'Password lama tidak sesuai']);
    }

    // 3. Update Password
    $user->password = Hash::make($request->new_password);
    $user->save();

    return redirect('/login')->with('status', 'Password berhasil diperbarui!');
    }
}
