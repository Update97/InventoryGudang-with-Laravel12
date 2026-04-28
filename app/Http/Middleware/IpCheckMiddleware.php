<?php

namespace App\Http\Middleware;


use App\Models\AllowedIP;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class IpCheckMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $clientIp = $request->ip();
        $cachedKey = "auth_ip_{$clientIp}";

        $isAllowed = Cache::remember($cachedKey, 3600, function () use ($clientIp){
            return AllowedIP::where('ip_address', '=', $clientIp, 'and')
                ->where('is_active', '=', true, 'and')
                ->exists();
        });
        if (!$isAllowed) {
            Cache::forget($cachedKey);

            Auth::logout();
             return redirect()->route('login')->with('error', "Akses ditolak: IP Anda tidak diizinkan: {$clientIp}");
            // abort(403, "Akses ditolak: IP Anda tidak diizinkan: {$clientIp}");
        }
        return $next($request);
    }
}
