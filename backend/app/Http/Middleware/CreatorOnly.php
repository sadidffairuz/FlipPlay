<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CreatorOnly {
    public function handle(Request $request, Closure $next) {
        if ($request->user()?->role !== 'creator') {
            return response()->json(['message' => 'Hanya creator yang boleh mengakses'], 403);
        }
        return $next($request);
    }
}
