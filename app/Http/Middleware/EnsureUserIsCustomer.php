<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsCustomer
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->user()?->organization_id) {
            abort(403, 'Access denied. Customer account required.');
        }
        return $next($request);
    }
}
