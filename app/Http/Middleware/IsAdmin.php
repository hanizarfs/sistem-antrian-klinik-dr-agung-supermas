<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class IsAdmin
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->user()->role->name !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Hanya admin yang bisa mengakses.'
            ], 403);
        }
        return $next($request);
    }
}
