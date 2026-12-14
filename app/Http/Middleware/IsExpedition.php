<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IsExpedition
{
    /**
     * Handle an incoming request — hanya izinkan akun ekspedisi yang terautentikasi via guard 'expedition'.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::guard('expedition')->check()) {
            if (Auth::guard('expedition')->user()->isExpedition()) {
                return $next($request);
            }

            Auth::guard('expedition')->logout();

            return redirect()->route('expedition.login')->with('error', 'Akses ditolak! Portal ini khusus untuk akun Ekspedisi Mitra.');
        }

        return redirect()->route('expedition.login')->with('error', 'Silakan masuk melalui Portal Ekspedisi.');
    }
}
