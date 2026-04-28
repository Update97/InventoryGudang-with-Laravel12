<?php

namespace App\Http\Controllers;

use App\Models\AllowedIP;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class AllowedIpController extends Controller
{
    public function index()
    {
        $ips = AllowedIP::orderBy('created_at', 'desc')->get();
        return view('admin.allowed_ips', compact('ips'));
    }
    
    public function store(Request $request)
    {
        $data = $request->validate([
            'ip_address' => 'required|ip|unique:allowed_i_p_s,ip_address',
            'label'      => 'nullable|string|max:255',
         ]);
        AllowedIP::create($data);
        
        Cache::forget("auth_ip_{$request->ip_address}");

        return redirect()->back()->with('success', 'IP Address berhasil ditambahkan ke daftar IP yang diizinkan.');
    }

    public function destroy(AllowedIP $allowedIP)
    {
        $ip = $allowedIP->ip_address;
        
        AllowedIP::destroy($allowedIP->id);
        Cache::forget("auth_ip_{$ip}");
        return redirect()->back()->with('success', 'IP Address berhasil dihapus dari daftar IP yang diizinkan.');
    }
}
