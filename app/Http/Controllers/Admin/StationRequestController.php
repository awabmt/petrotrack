<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Station;
use App\Models\StationRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class StationRequestController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($req, $next) {
            if (auth()->user()->organization_id || auth()->user()->station_id) {
                abort(403);
            }
            return $next($req);
        });
    }

    public function index(Request $request)
    {
        $query = StationRequest::with('station')->latest();
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        $requests = $query->paginate(20)->withQueryString();
        return view('admin.station-requests.index', compact('requests'));
    }

    public function show(StationRequest $station_request)
    {
        $station_request->load('station');
        return view('admin.station-requests.show', ['request' => $station_request]);
    }

    public function approve(StationRequest $station_request)
    {
        if ($station_request->status !== StationRequest::STATUS_PENDING) {
            return redirect()->route('admin.station-requests.show', $station_request)
                ->with('error', __('Request already processed.'));
        }

        $stationCode = $this->generateUniqueStationCode();
        $station = Station::create([
            'station_code' => $stationCode,
            'name' => $station_request->station_name,
            'name_ar' => $station_request->station_name_ar,
            'email' => $station_request->email,
            'phone' => $station_request->phone,
            'address' => $station_request->address,
            'city' => $station_request->city,
            'is_active' => true,
        ]);

        $station_request->update([
            'status' => StationRequest::STATUS_APPROVED,
            'station_id' => $station->id,
            'processed_by' => auth()->id(),
            'processed_at' => now(),
        ]);

        $user = User::where('email', $station_request->email)->first();
        if ($user) {
            $user->update([
                'station_id' => $station->id,
                'name' => $user->name ?: $station_request->contact_name,
                'name_ar' => $user->name_ar ?? $station_request->contact_name_ar,
                'phone' => $user->phone ?? $station_request->phone,
            ]);
        } else {
            $user = User::create([
                'name' => $station_request->contact_name,
                'name_ar' => $station_request->contact_name_ar,
                'email' => $station_request->email,
                'phone' => $station_request->phone,
                'station_id' => $station->id,
                'password' => Hash::make(Str::random(32)),
                'is_active' => true,
            ]);
        }
        if (!$user->hasRole('station_manager')) {
            $user->assignRole('station_manager');
        }

        return redirect()->route('admin.station-requests.show', $station_request)
            ->with('success', __('Station request approved. Station code: :code', ['code' => $stationCode]));
    }

    public function reject(Request $request, StationRequest $station_request)
    {
        if ($station_request->status !== StationRequest::STATUS_PENDING) {
            return redirect()->route('admin.station-requests.show', $station_request)
                ->with('error', __('Request already processed.'));
        }

        $station_request->update([
            'status' => StationRequest::STATUS_REJECTED,
            'rejection_reason' => $request->input('rejection_reason'),
            'processed_by' => auth()->id(),
            'processed_at' => now(),
        ]);

        return redirect()->route('admin.station-requests.show', $station_request)
            ->with('success', __('Station request rejected.'));
    }

    private function generateUniqueStationCode(): string
    {
        $max = Station::max('id');
        $num = ($max ?? 0) + 1;
        $code = 'ST' . str_pad((string) $num, 3, '0', STR_PAD_LEFT);
        while (Station::where('station_code', $code)->exists()) {
            $num++;
            $code = 'ST' . str_pad((string) $num, 3, '0', STR_PAD_LEFT);
        }
        return $code;
    }
}
