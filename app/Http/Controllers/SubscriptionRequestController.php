<?php

namespace App\Http\Controllers;

use App\Helpers\OrderNumber;
use App\Models\StationRequest;
use App\Models\SubscriptionPlan;
use App\Models\SubscriptionRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class SubscriptionRequestController extends Controller
{
    public function form(Request $request)
    {
        $plans = SubscriptionPlan::where('is_active', true)->orderBy('price_sdg')->get();
        $selectedPlan = $request->get('plan') ? SubscriptionPlan::find($request->get('plan')) : null;
        return view('public.subscription-request', compact('plans', 'selectedPlan'));
    }

    public function submit(Request $request)
    {
        $valid = $request->validate([
            'subscription_plan_id' => 'required|exists:subscription_plans,id',
            'requester_type' => 'required|in:individual,company,government',
            'requester_name' => 'required|string|max:255',
            'requester_name_ar' => 'nullable|string|max:255',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:64',
            'address' => 'nullable|string',
            'tax_id' => 'nullable|string|max:64',
            'company_name' => 'nullable|string|max:255',
            'company_name_ar' => 'nullable|string|max:255',
            'amount_paid_sdg' => 'nullable|integer|min:0',
            'bank_reference' => 'nullable|string|max:255',
            'transfer_notes' => 'nullable|string',
            'proof' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $proofPath = null;
        if ($request->hasFile('proof')) {
            $proofPath = $request->file('proof')->store('subscription-proofs', 'local');
        }

        $valid['order_number'] = OrderNumber::generate();
        $valid['proof_path'] = $proofPath;
        $valid['status'] = SubscriptionRequest::STATUS_PENDING;
        if (isset($valid['amount_paid_sdg']) && $valid['amount_paid_sdg'] > 0) {
            $valid['amount_paid_sdg'] = $valid['amount_paid_sdg'] * 100; // store in piastres
        }

        SubscriptionRequest::create($valid);

        return redirect()->route('subscription.status')
            ->with('success', __('Request submitted. Order number: :order', ['order' => $valid['order_number']]))
            ->with('success_order_number', $valid['order_number']);
    }

    public function submitStationRequest(Request $request)
    {
        $valid = $request->validate([
            'station_name' => 'required|string|max:255',
            'station_name_ar' => 'nullable|string|max:255',
            'contact_name' => 'required|string|max:255',
            'contact_name_ar' => 'nullable|string|max:255',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:64',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:255',
            'terms_accepted' => 'required|accepted',
        ], [
            'terms_accepted.accepted' => __('You must read and accept the terms to register a station.'),
        ]);

        $valid['order_number'] = OrderNumber::forStation();
        $valid['status'] = StationRequest::STATUS_PENDING;
        $valid['terms_accepted_at'] = now();
        unset($valid['terms_accepted']);

        StationRequest::create($valid);

        return redirect()
            ->route('subscription.request')
            ->with('success_station', __('Station request submitted. Order number: :order', ['order' => $valid['order_number']]))
            ->with('success_station_order_number', $valid['order_number']);
    }

    public function statusForm()
    {
        return view('public.subscription-status');
    }

    public function statusCheck(Request $request)
    {
        $request->validate(['email' => 'required|email', 'order_number' => 'required|string']);
        $req = SubscriptionRequest::with('plan', 'organization')
            ->where('email', $request->email)
            ->where('order_number', $request->order_number)
            ->first();
        if (!$req) {
            return back()->with('error', __('No request found for this email and order number.'));
        }
        return view('public.subscription-status-result', ['request' => $req]);
    }

    public function stationStatusCheck(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'order_number' => 'required|string|max:32',
        ], [], [
            'email' => __('Email'),
            'order_number' => __('Order number'),
        ]);

        $stationReq = StationRequest::with(['station', 'station.users'])
            ->where('email', $request->email)
            ->where('order_number', $request->order_number)
            ->first();

        if (!$stationReq) {
            return back()->with('error', __('No station request found for this email and order number.'))->withInput();
        }

        return view('public.station-status-result', ['request' => $stationReq]);
    }

    /**
     * Set password for the approved subscription account (company user).
     */
    public function setPassword(Request $request)
    {
        $req = SubscriptionRequest::with('organization')
            ->where('email', $request->input('email'))
            ->where('order_number', $request->input('order_number'))
            ->first();

        if (! $req || $req->status !== SubscriptionRequest::STATUS_APPROVED || ! $req->organization_id) {
            return redirect()->route('subscription.status')->with('error', __('Invalid or not approved request.'));
        }

        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'order_number' => 'required|string',
            'password' => ['required', 'confirmed', Password::defaults()],
        ], [], ['password' => __('Password')]);

        if ($validator->fails()) {
            return view('public.subscription-status-result', ['request' => $req])->withErrors($validator)->withInput();
        }

        $valid = $validator->validated();
        $user = User::where('email', $valid['email'])
            ->where('organization_id', $req->organization_id)
            ->first();

        if (! $user) {
            return view('public.subscription-status-result', ['request' => $req])
                ->withErrors(['email' => [__('User account not found. Contact support.')]]);
        }

        $user->update(['password' => Hash::make($valid['password'])]);

        return redirect()->route('login')->with('success', __('Password set successfully. You can now log in with your company code, email and password.'));
    }

    /**
     * Set password for the approved station account (station manager user).
     */
    public function setStationPassword(Request $request)
    {
        $stationReq = StationRequest::with('station')
            ->where('email', $request->input('email'))
            ->where('order_number', $request->input('order_number'))
            ->first();

        if (!$stationReq || $stationReq->status !== StationRequest::STATUS_APPROVED || !$stationReq->station_id) {
            return redirect()->route('subscription.status')->with('error', __('Invalid or not approved station request.'));
        }

        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'order_number' => 'required|string|max:32',
            'password' => ['required', 'confirmed', Password::defaults()],
        ], [], ['password' => __('Password')]);

        if ($validator->fails()) {
            $stationReq->load(['station', 'station.users']);
            return view('public.station-status-result', ['request' => $stationReq])->withErrors($validator)->withInput();
        }

        $valid = $validator->validated();
        $user = User::where('email', $valid['email'])
            ->where('station_id', $stationReq->station_id)
            ->first();

        if (!$user) {
            $user = User::where('email', $valid['email'])->first();
            if ($user) {
                $user->update([
                    'station_id' => $stationReq->station_id,
                    'name' => $user->name ?: $stationReq->contact_name,
                    'name_ar' => $user->name_ar ?? $stationReq->contact_name_ar,
                    'phone' => $user->phone ?? $stationReq->phone,
                ]);
                if (!$user->hasRole('station_manager')) {
                    $user->assignRole('station_manager');
                }
            } else {
                $user = User::create([
                    'name' => $stationReq->contact_name,
                    'name_ar' => $stationReq->contact_name_ar,
                    'email' => $stationReq->email,
                    'phone' => $stationReq->phone,
                    'station_id' => $stationReq->station_id,
                    'password' => Hash::make(Str::random(32)),
                    'is_active' => true,
                ]);
                $user->assignRole('station_manager');
            }
        }

        $user->update(['password' => Hash::make($valid['password'])]);

        return redirect()->route('login.station')->with('success', __('Password set successfully. You can now log in with your station code, email and password.'));
    }
}
