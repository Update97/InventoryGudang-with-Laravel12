<?php

namespace App\Traits;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

trait LogActivity
{
    /**
     * Fungsi ini yang akan kita panggil di Controller
     */
    public function recordLog($activity, $description, $before = null, $after = null)
    {
        ActivityLog::create([
            'user_id'    => Auth::id(), // Mengambil ID user yang sedang login
            'activity'   => $activity,
            'description'=> $description,
            // Jika data berupa array/object, ubah ke JSON agar bisa masuk ke database
            'before'     => $before ? json_encode($before) : null,
            'after'      => $after ? json_encode($after) : null,
            'ip_address' => request()->ip(), // Mengambil IP pengguna
        ]);
    }
}