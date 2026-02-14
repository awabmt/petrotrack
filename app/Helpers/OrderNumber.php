<?php

namespace App\Helpers;

class OrderNumber
{
    public static function generate(): string
    {
        $year = date('Y');
        $last = \App\Models\SubscriptionRequest::whereYear('created_at', $year)->max('id') ?? 0;
        $seq = str_pad((string) ($last + 1), 6, '0', STR_PAD_LEFT);
        return "PT-{$year}-{$seq}";
    }

    public static function forStation(): string
    {
        $year = date('Y');
        $last = \App\Models\StationRequest::whereYear('created_at', $year)->max('id') ?? 0;
        $seq = str_pad((string) ($last + 1), 6, '0', STR_PAD_LEFT);
        return "ST-{$year}-{$seq}";
    }
}
