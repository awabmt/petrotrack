<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Deposit;
use App\Services\WalletService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DepositController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($r, $next) { if (auth()->user()->organization_id || auth()->user()->station_id) abort(403); return $next($r); });
    }

    public function index()
    {
        $deposits = Deposit::with('organization')->latest()->paginate(20);
        $pendingCount = Deposit::where('status', Deposit::STATUS_PENDING)->count();
        $approvedCount = Deposit::where('status', Deposit::STATUS_APPROVED)->count();
        $rejectedCount = Deposit::where('status', Deposit::STATUS_REJECTED)->count();
        return view('admin.deposits.index', compact('deposits', 'pendingCount', 'approvedCount', 'rejectedCount'));
    }

    public function show(Deposit $deposit)
    {
        $deposit->load('organization');
        return view('admin.deposits.show', compact('deposit'));
    }

    /**
     * Serve the transfer proof file.
     */
    public function proof(Deposit $deposit): StreamedResponse
    {
        if (! $deposit->proof_path) {
            abort(404, __('Payment proof not uploaded.'));
        }
        $path = storage_path('app/' . $deposit->proof_path);
        if (! is_file($path)) {
            abort(404, __('File not found.'));
        }
        $mime = mime_content_type($path) ?: 'application/octet-stream';
        $name = basename($deposit->proof_path);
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

    public function approve(Deposit $deposit)
    {
        if ($deposit->status !== Deposit::STATUS_PENDING) {
            return redirect()->route('admin.deposits.show', $deposit)->with('error', __('Deposit already processed.'));
        }
        try {
            app(WalletService::class)->applyDeposit($deposit);
        } catch (\Throwable $e) {
            return redirect()->route('admin.deposits.show', $deposit)->with('error', $e->getMessage());
        }
        $deposit->update([
            'status' => Deposit::STATUS_APPROVED,
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);
        return redirect()->route('admin.deposits.show', $deposit)->with('success', __('Deposit approved. Main wallet credited.'));
    }

    public function reject(Request $request, Deposit $deposit)
    {
        if ($deposit->status !== Deposit::STATUS_PENDING) {
            return redirect()->route('admin.deposits.show', $deposit)->with('error', __('Deposit already processed.'));
        }
        $request->validate(['rejection_reason' => 'nullable|string|max:500']);
        $deposit->update([
            'status' => Deposit::STATUS_REJECTED,
            'rejection_reason' => $request->rejection_reason,
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);
        return redirect()->route('admin.deposits.show', $deposit)->with('success', __('Deposit rejected.'));
    }
}
