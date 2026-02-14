<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('Print card') }} - {{ $vehicle->plate }}</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap');
        * { box-sizing: border-box; }
        body {
            font-family: 'Cairo', sans-serif;
            margin: 0;
            padding: 20px;
            color: #1e3a5f;
            background: #f5f5f5;
        }
        @media print {
            body { background: #fff; padding: 0; }
            .no-print { display: none !important; }
            .card-wrap { box-shadow: none; border: 2px solid #1e3a5f; }
        }
        .no-print {
            margin-bottom: 16px;
        }
        .no-print .btn {
            display: inline-block;
            padding: 10px 20px;
            background: #1e3a5f;
            color: #fff;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
        }
        .no-print .btn:hover { background: #2a4a6f; }
        .card-wrap {
            max-width: 420px;
            margin: 0 auto;
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        .label {
            border: 3px solid #1e3a5f;
            padding: 28px;
            text-align: center;
        }
        .card-logo {
            max-width: 200px;
            height: auto;
            margin: 0 auto 20px;
            display: block;
        }
        .org-name {
            font-weight: 600;
            color: #1e3a5f;
            font-size: 16px;
            margin: 8px 0;
        }
        .plate {
            font-size: 32px;
            font-weight: 700;
            color: #1e3a5f;
            letter-spacing: 3px;
            margin: 12px 0;
        }
        .meta {
            font-size: 15px;
            color: #444;
            margin: 8px 0;
        }
        .meta strong { color: #1e3a5f; }
        .qr-wrap {
            margin: 20px auto;
            padding: 16px;
            background: #fff;
            display: inline-block;
            border: 1px solid #ddd;
            min-width: 220px;
        }
        .qr-wrap svg { display: block; width: 220px; height: auto; }
        .footer {
            margin-top: 16px;
            font-size: 12px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="no-print">
        <button type="button" onclick="window.print();" class="btn">{{ __('Print') }}</button>
        <a href="{{ route('customer.vehicles.show', $vehicle) }}" class="btn" style="margin-left:10px;">{{ __('Back') }}</a>
    </div>
    <div class="card-wrap">
        <div class="label">
            <img src="{{ asset('images/Asset 9-8.png') }}" alt="{{ __('messages.app_name') }}" class="card-logo" />
            <div class="org-name">{{ $vehicle->organization->name }}</div>
            @if($vehicle->organization->name_ar)
                <div class="org-name" style="font-size:15px;">{{ $vehicle->organization->name_ar }}</div>
            @endif
            <div class="plate">{{ $vehicle->plate }}</div>
            @if($vehicle->brand || $vehicle->model || $vehicle->fuel_type)
                <div class="meta">
                    @if($vehicle->brand)<span>{{ __('Brand') }}: <strong>{{ $vehicle->brand }}</strong></span>@endif
                    @if($vehicle->model) &nbsp;|&nbsp; <span>{{ __('Model') }}: <strong>{{ $vehicle->model }}</strong></span>@endif
                    @if($vehicle->fuel_type) &nbsp;|&nbsp; <span>{{ __('Fuel type') }}: <strong>{{ $vehicle->fuel_type === 'diesel' ? __('Diesel') : __('Petrol') }}</strong></span>@endif
                </div>
            @endif
            <div class="qr-wrap">{!! $qrSvg !!}</div>
            <div style="margin-top: 8px; font-size: 11px; color: #666;">{{ __('Enter PIN when completing refuel') }}</div>
            <div class="footer">{{ config('app.name') }} &middot; {{ __('Vehicle card') }}</div>
        </div>
    </div>
</body>
</html>
