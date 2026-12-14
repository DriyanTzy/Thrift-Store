<?php

namespace App\Http\Middleware;

use App\Models\Admin;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    /**
     * Handle an incoming request — hanya izinkan akun Admin (tabel admins) via guard 'admin'.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::guard('admin')->check()) {
            $admin = Auth::guard('admin')->user();

            if ($admin instanceof Admin || (method_exists($admin, 'isAdmin') && $admin->isAdmin())) {
                return $next($request);
            }

            Auth::guard('admin')->logout();

            return redirect('/')->with('error', 'Akses ditolak! Halaman ini hanya untuk Administrator.');
        }

        return redirect()->route('admin.login')->with('error', 'Silakan masuk melalui Portal Khusus Admin.');
    }
}
