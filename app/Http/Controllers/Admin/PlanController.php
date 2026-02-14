<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SubscriptionPlan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PlanController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($r, $next) { if (auth()->user()->organization_id || auth()->user()->station_id) abort(403); return $next($r); });
    }

    public function index(): View
    {
        $plans = SubscriptionPlan::orderBy('price_sdg')->paginate(20);
        return view('admin.plans.index', compact('plans'));
    }

    public function create(): View
    {
        return view('admin.plans.create', ['plan' => new SubscriptionPlan]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'vehicle_limit' => $request->filled('vehicle_limit') ? $request->input('vehicle_limit') : null,
            'user_limit' => $request->filled('user_limit') ? $request->input('user_limit') : null,
        ]);
        $validated = $this->validatePlan($request, null);
        $validated['price_sdg'] = (int) round((float) $validated['price_sdg'] * 100);
        $validated['slug'] = !empty(trim((string) ($validated['slug'] ?? ''))) ? trim($validated['slug']) : Str::slug($validated['name']);
        $validated['limits_metadata'] = $this->limitsMetadataFromRequest($request);
        $validated['is_active'] = $request->boolean('is_active');
        SubscriptionPlan::create($validated);
        return redirect()->route('admin.plans.index')->with('success', __('Plan created.'));
    }

    public function edit(SubscriptionPlan $plan): View
    {
        return view('admin.plans.edit', compact('plan'));
    }

    public function update(Request $request, SubscriptionPlan $plan): RedirectResponse
    {
        $request->merge([
            'vehicle_limit' => $request->filled('vehicle_limit') ? $request->input('vehicle_limit') : null,
            'user_limit' => $request->filled('user_limit') ? $request->input('user_limit') : null,
        ]);
        $validated = $this->validatePlan($request, $plan);
        $validated['price_sdg'] = (int) round((float) $validated['price_sdg'] * 100);
        $validated['slug'] = !empty(trim((string) ($validated['slug'] ?? ''))) ? trim($validated['slug']) : Str::slug($validated['name']);
        $validated['limits_metadata'] = $this->limitsMetadataFromRequest($request);
        $validated['is_active'] = $request->boolean('is_active');
        $plan->update($validated);
        return redirect()->route('admin.plans.index')->with('success', __('Plan updated.'));
    }

    private function validatePlan(Request $request, ?SubscriptionPlan $plan): array
    {
        $slugRule = Rule::unique('subscription_plans', 'slug');
        if ($plan) {
            $slugRule->ignore($plan->id);
        }
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'name_ar' => ['nullable', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', $slugRule],
            'duration_days' => ['required', 'integer', 'min:1', 'max:3660'],
            'price_sdg' => ['required', 'numeric', 'min:0'],
            'vehicle_limit' => ['nullable', 'integer', 'min:0'],
            'user_limit' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['sometimes', 'boolean'],
        ], [], [
            'name' => __('Name'),
            'name_ar' => __('Name (Arabic)'),
            'slug' => __('Slug'),
            'duration_days' => __('Duration (days)'),
            'price_sdg' => __('Price (SDG)'),
            'vehicle_limit' => __('Vehicle limit'),
            'user_limit' => __('User limit'),
            'is_active' => __('Active'),
        ]);
    }

    private function limitsMetadataFromRequest(Request $request): array
    {
        return [
            'can_export_pdf' => $request->boolean('can_export_pdf'),
            'can_export_excel' => $request->boolean('can_export_excel'),
            'api_access' => $request->boolean('api_access'),
            'support_level' => $request->input('support_level', 'email'),
        ];
    }
}
