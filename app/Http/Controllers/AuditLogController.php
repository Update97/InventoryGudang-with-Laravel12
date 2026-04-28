<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $query = \App\Models\ActivityLog::with('user')->orderBy('created_at', 'desc');

        // Menangkap nilai dari select option (default ke 30 jika tidak ada)
        $rentangWaktu = $request->input('rentang_waktu', '30');

        // Logika filter berdasarkan pilihan
        if ($rentangWaktu == '7') {
            $query->where('created_at', '>=', now()->subDays(7));
        } elseif ($rentangWaktu == '30') {
            $query->where('created_at', '>=', now()->subDays(30));
        }
        // Jika nilainya 'semua', sistem akan melewati kondisi if ini
        // dan menampilkan semua data tanpa filter tanggal.

        $logs = $query->get();

        return view('pages.audit.index', compact('logs'));
    }
}
