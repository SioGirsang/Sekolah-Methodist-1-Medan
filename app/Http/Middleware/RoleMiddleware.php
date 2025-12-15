<?php

namespace App\Http\Middleware;

use Closure;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;

class RoleMiddleware

{

    public function handle(Request $request, Closure $next, $role)

    {
        // Periksa apakah user sudah login

        if (!Auth::check()) {

            return redirect()->route('login');
        }

        // Periksa apakah role user cocok

        if (Auth::user()->role !== $role) {

            abort(403, 'Akses ditolak. Role tidak sesuai.');
        }

        return $next($request);
    }
}
