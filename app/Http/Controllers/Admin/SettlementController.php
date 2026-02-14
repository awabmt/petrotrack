<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SettlementRequest;
use App\Services\SettlementService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SettlementController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($r, $next) { if (auth()->user()->organization_id || auth()->user()->station_id) abort(403); return $next($r); });
    }

    public function index()
    {
        $settlements = SettlementRequest::with('station')->latest()->paginate(20);
        $pendingAmount = SettlementRequest::where('status', 'pending')->sum('amount');
        $pendingCount = SettlementRequest::where('status', 'pending')->count();
        return view('admin.settlements.index', compact('settlements', 'pendingAmount', 'pendingCount'));
    }

    public function show(SettlementRequest $settlement)
    {
        $settlement->load('station');
        return view('admin.settlements.show', compact('settlement'));
    }

    /**
     * Serve the transfer receipt file.
     */
    public function receipt(SettlementRequest $settlement): StreamedResponse
    {
        if (! $settlement->receipt_path) {
            abort(404, __('Transfer receipt not uploaded.'));
        }
        $path = storage_path('app/' . $settlement->receipt_path);
        if (! is_file($path)) {
            abort(404, __('File not found.'));
        }
        $mime = mime_content_type($path) ?: 'application/octet-stream';
        $name = basename($settlement->receipt_path);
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

    public function approve(Request $request, SettlementRequest $settlement): RedirectResponse
    {
        if ($settlement->status !== SettlementRequest::STATUS_PENDING) {
            return redirect()->route('admin.settlements.show', $settlement)
                ->with('error', __('Settlement already processed.'));
        }

        $request->validate([
            'receipt' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ], [
            'receipt.required' => __('Please attach the transfer receipt.'),
            'receipt.mimes' => __('Receipt must be PDF, JPG or PNG.'),
            'receipt.max' => __('Receipt file size must not exceed 5MB.'),
        ]);

        try {
            $path = $request->file('receipt')->store('settlement-receipts', 'local');
        } catch (\Throwable $e) {
            return redirect()->route('admin.settlements.show', $settlement)
                ->with('error', __('Failed to upload receipt.') . ' ' . $e->getMessage());
        }

        try {
            app(SettlementService::class)->approveSettlement($settlement, $path);
        } catch (\Throwable $e) {
            if ($path && Storage::disk('local')->exists($path)) {
                Storage::disk('local')->delete($path);
            }
            return redirect()->route('admin.settlements.show', $settlement)
                ->with('error', $e->getMessage());
        }

        return redirect()->route('admin.settlements.show', $settlement)
            ->with('success', __('Settlement approved. Transfer receipt saved.'));
    }

    public function reject(Request $request, SettlementRequest $settlement): RedirectResponse
    {
        if ($settlement->status !== SettlementRequest::STATUS_PENDING) {
            return redirect()->route('admin.settlements.show', $settlement)
                ->with('error', __('Settlement already processed.'));
        }

        $request->validate([
            'rejection_reason' => 'nullable|string|max:500',
        ], [
            'rejection_reason.max' => __('Rejection reason must not exceed 500 characters.'),
        ]);

        try {
            app(SettlementService::class)->rejectSettlement($settlement, $request->rejection_reason);
        } catch (\Throwable $e) {
            return redirect()->route('admin.settlements.show', $settlement)
                ->with('error', $e->getMessage());
        }

        return redirect()->route('admin.settlements.show', $settlement)
            ->with('success', __('Settlement rejected.'));
    }
}
