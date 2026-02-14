<?php

namespace App\Jobs;

use App\Services\AllocationService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class RunDailyAllocationsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(AllocationService $allocationService): void
    {
        $results = $allocationService->runDailyAllocations();
        Log::info('Daily allocations run', ['results' => $results]);
    }
}
