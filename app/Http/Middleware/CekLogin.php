<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CekLogin
{
    /**
     * Pemakaian: middleware('login') untuk semua user yang sudah login,
     *            middleware('login:admin') khusus admin.
     */
    public function handle(Request $request, Closure $next, ?string $role = null)
    {
        $user = session('user');

        if (!$user) {
            session(['url.intended' => $request->fullUrl()]);
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        if ($role && $user['role'] !== $role) {
            return redirect('/')->with('error', 'Anda tidak memiliki akses ke halaman tersebut.');
        }

        return $next($request);
    }
}
