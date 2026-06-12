<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class UserMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user || $user->role !== 'user') {
            abort(403, 'Akses ditolak. Halaman ini hanya untuk pengguna.');
        }

        return $next($request);
    }
}
