<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class LogRequests
{
    public function handle(Request $request, Closure $next)
    {
        // Q3(a): Log every URL visited
        Log::info('Page Accessed: ' . $request->url());
        return $next($request);
    }
}