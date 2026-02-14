<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        if (!$user->hasRole('admin')) {
            abort(403, __('Access denied.'));
        }

        $adminPassword = config('petrotrack.admin_access_password');

        if ($adminPassword === '' || $adminPassword === null) {
            return $next($request);
        }

        if (session('admin_access_verified')) {
            return $next($request);
        }

        if ($request->is('admin/verify') || $request->is('admin/verify/*')) {
            return $next($request);
        }

        return redirect()->route('admin.verify');
    }
}
