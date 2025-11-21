<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, $role)
    {
        if (!Auth::check()) {
            return redirect('/login'); // jika belum login
        }

        $user = Auth::user();
        if ($user->role != $role) {
            abort(403, 'Unauthorized'); // jika role tidak sesuai
        }

        return $next($request);
    }
}
