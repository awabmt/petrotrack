<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminVerifyController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if (!auth()->user()->hasRole('admin')) {
                abort(403, __('Access denied.'));
            }
            return $next($request);
        });
    }

    public function showForm()
    {
        if (session('admin_access_verified')) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.verify');
    }

    public function verify(Request $request)
    {
        $password = config('petrotrack.admin_access_password');
        if ($password === '' || $password === null) {
            session(['admin_access_verified' => true]);
            return redirect()->route('admin.dashboard');
        }

        $request->validate([
            'admin_password' => 'required|string',
        ], [], [
            'admin_password' => __('Admin access password'),
        ]);

        if ($request->input('admin_password') !== $password) {
            return back()->withErrors(['admin_password' => __('Invalid admin access password.')]);
        }

        session(['admin_access_verified' => true]);
        return redirect()->intended(route('admin.dashboard'));
    }
}
