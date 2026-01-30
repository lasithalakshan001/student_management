<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // We need this to check the real user

class AdminAccess
{
    public function handle(Request $request, Closure $next)
    {
        // Check if user is Logged In AND is an Admin
        if (Auth::check() && Auth::user()->user_type === 'admin') {
            return $next($request);
        }

        // If not, block them
        abort(403, 'Unauthorized: Admins Only');
    }
}