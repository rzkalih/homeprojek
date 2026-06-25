<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class AdminOnly
{
    public function handle($request, Closure $next)
    {
        // belum login → redirect ke login (bukan abort)
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // cek email admin dari config
        if (Auth::user()->email !== config('admin.email')) {
            abort(403, 'Admin only');
        }

        return $next($request);
    }
}
