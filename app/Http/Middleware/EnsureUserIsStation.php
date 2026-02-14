<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsStation
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->user()?->station_id) {
            abort(403, 'Access denied. Station account required.');
        }
        return $next($request);
    }
}
