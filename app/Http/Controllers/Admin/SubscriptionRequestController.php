<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Organization;
use App\Models\Subscription;
use App\Models\SubscriptionRequest;
use App\Models\User;
use App\Services\WalletService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SubscriptionRequestController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($req, $next) {
            if (auth()->user()->organization_id || auth()->user()->station_id) abort(403);
            return $next($req);
        });
    }

    public function index()
    {
        $requests = SubscriptionRequest::with('plan')->latest()->paginate(20);
        return view('admin.subscription-requests.index', compact('requests'));
    }

    public function show(SubscriptionRequest $subscription_request)
    {
        $subscription_request->load('plan', 'organization');
        return view('admin.subscription-requests.show', ['request' => $subscription_request]);
    }

    /**
     * Serve the payment proof file for admin (view transfer).
     */
    public function proof(SubscriptionRequest $subscription_request): StreamedResponse
    {
        if (! $subscription_request->proof_path) {
            abort(404, __('Payment proof not uploaded.'));
        }
        $path = storage_path('app/' . $subscription_request->proof_path);
        if (! is_file($path)) {
            abort(404, __('File not found.'));
        }
        $mime = mime_content_type($path) ?: 'application/octet-stream';
        $name = basename($subscription_request->proof_path);

        return response()->streamDownload(function () use ($path) {
            $stream = fopen($path, 'r');
            if ($stream) {
                fpassthru($stream);
                fclose($stream);
            }
        }, $name, [
            'Content-Type' => $mime,
            'Content-Disposition' => 'inline; filename="' . $name . '"',
        ]);
    }

    public function approve(SubscriptionRequest $subscription_request)
    {
        if ($subscription_request->status !== SubscriptionRequest::STATUS_PENDING) {
            return redirect()->route('admin.subscription-requests.show', $subscription_request)
                ->with('error', __('Request already processed.'));
        }

        $plan = $subscription_request->plan;
        if (!$plan) {
            return redirect()->back()->with('error', __('Plan not found.'));
        }

        $companyCode = self::generateUniqueCompanyCode();
        $org = Organization::firstOrCreate(
            ['company_code' => $companyCode],
            [
                'type' => $subscription_request->requester_type,
                'name' => $subscription_request->company_name ?: $subscription_request->requester_name,
                'name_ar' => $subscription_request->requester_name_ar,
                'email' => $subscription_request->email,
                'phone' => $subscription_request->phone,
                'is_active' => true,
            ]
        );

        app(WalletService::class)->getOrCreateWallet($org, 'main');

        $user = User::where('email', $subscription_request->email)->first();
        if ($user) {
            $user->update(['organization_id' => $org->id]);
            if (! $user->hasAnyRole(['customer_admin', 'customer_user'])) {
                $user->assignRole('customer_admin');
            }
        } else {
            $user = User::create([
                'name' => $subscription_request->requester_name,
                'name_ar' => $subscription_request->requester_name_ar,
                'email' => $subscription_request->email,
                'phone' => $subscription_request->phone,
                'organization_id' => $org->id,
                'password' => bcrypt(str()->random(12)),
                'is_active' => true,
            ]);
            $user->assignRole('customer_admin');
        }

        Subscription::create([
            'organization_id' => $org->id,
            'subscription_plan_id' => $plan->id,
            'starts_at' => now(),
            'ends_at' => now()->addDays($plan->duration_days),
            'status' => Subscription::STATUS_ACTIVE,
        ]);

        $subscription_request->update([
            'status' => SubscriptionRequest::STATUS_APPROVED,
            'organization_id' => $org->id,
            'processed_by' => auth()->id(),
            'processed_at' => now(),
        ]);

        return redirect()->route('admin.subscription-requests.show', $subscription_request)
            ->with('success', __('Subscription approved. Organization code: :code', ['code' => $org->company_code]));
    }

    public function reject(Request $request, SubscriptionRequest $subscription_request)
    {
        if ($subscription_request->status !== SubscriptionRequest::STATUS_PENDING) {
            return redirect()->route('admin.subscription-requests.show', $subscription_request)
                ->with('error', __('Request already processed.'));
        }

        $subscription_request->update([
            'status' => SubscriptionRequest::STATUS_REJECTED,
            'rejection_reason' => $request->input('rejection_reason'),
            'processed_by' => auth()->id(),
            'processed_at' => now(),
        ]);

        return redirect()->route('admin.subscription-requests.show', $subscription_request)
            ->with('success', __('Subscription rejected.'));
    }

    /**
     * Generate a unique 4-digit company code (1000–9999).
     */
    private static function generateUniqueCompanyCode(): string
    {
        $attempts = 0;
        $maxAttempts = 100;
        do {
            $code = (string) random_int(1000, 9999);
            if (! Organization::where('company_code', $code)->exists()) {
                return $code;
            }
            $attempts++;
        } while ($attempts < $maxAttempts);

        throw new \RuntimeException('Unable to generate unique company code.');
    }
}
