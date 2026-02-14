<?php

namespace App\Http\Controllers\Station;

use App\Http\Controllers\Controller;
use App\Models\Attendant;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AttendantController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(\App\Http\Middleware\EnsureUserIsStation::class);
    }

    public function index()
    {
        $station = auth()->user()->station;
        $attendants = $station->attendants()->with('user')->latest()->paginate(20);
        return view('station.attendants.index', compact('attendants'));
    }

    public function create()
    {
        return view('station.attendants.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $station = auth()->user()->station;

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => ['required', 'confirmed', Password::defaults()],
        ], [], [
            'name' => __('Name'),
            'email' => __('Email'),
            'password' => __('Password'),
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'station_id' => $station->id,
            'password' => Hash::make($request->password),
            'is_active' => true,
        ]);
        $user->assignRole('attendant');

        Attendant::create([
            'station_id' => $station->id,
            'user_id' => $user->id,
            'is_active' => true,
        ]);

        return redirect()->route('station.attendants.index')->with('success', __('Employee created. They can log in to the mobile app with this email and password.'));
    }

    public function toggleActive(Request $request, Attendant $attendant): RedirectResponse
    {
        $station = auth()->user()->station;
        if ($attendant->station_id !== $station->id) {
            abort(403);
        }

        $attendant->update(['is_active' => !$attendant->is_active]);
        $message = $attendant->is_active
            ? __('Employee enabled. They can use the app again.')
            : __('Employee disabled. They can no longer use the app.');

        return redirect()->route('station.attendants.index')->with('success', $message);
    }
}
