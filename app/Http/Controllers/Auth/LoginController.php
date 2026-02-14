<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login-choose');
    }

    public function showAdminLoginForm()
    {
        return view('auth.login-admin');
    }

    public function showCustomerLoginForm()
    {
        return view('auth.login-customer');
    }

    public function showStationLoginForm()
    {
        return view('auth.login-station');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'company_code' => 'nullable|string',
            'station_code' => 'nullable|string',
        ]);

        if (!Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            throw ValidationException::withMessages(['email' => [__('auth.failed')]]);
        }

        $user = Auth::user();
        if (!$user->is_active) {
            Auth::logout();
            throw ValidationException::withMessages(['email' => [__('Account is disabled.')]]);
        }

        if ($user->organization_id) {
            if (!$request->company_code) {
                Auth::logout();
                throw ValidationException::withMessages(['company_code' => [__('Company code is required.')]]);
            }
            if ($user->organization->company_code !== $request->company_code) {
                Auth::logout();
                throw ValidationException::withMessages(['company_code' => [__('Invalid company code.')]]);
            }
            return redirect()->intended(route('customer.dashboard'));
        }

        if ($user->station_id) {
            if (!$request->station_code) {
                Auth::logout();
                throw ValidationException::withMessages(['station_code' => [__('Station code is required.')]]);
            }
            $station = $user->station;
            if (!$station || $station->station_code !== $request->station_code) {
                Auth::logout();
                throw ValidationException::withMessages(['station_code' => [__('Invalid station code.')]]);
            }
            if (!$station->is_active) {
                Auth::logout();
                throw ValidationException::withMessages(['station_code' => [__('Station is disabled. Contact admin.')]]);
            }
            return redirect()->intended(route('station.dashboard'));
        }

        // Customer role but no organization yet: direct to subscription request
        if (!$user->organization_id && $user->hasRole(['customer_admin', 'customer_user'])) {
            return redirect()->intended(route('subscription.request'));
        }

        return redirect()->intended(route('admin.dashboard'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
