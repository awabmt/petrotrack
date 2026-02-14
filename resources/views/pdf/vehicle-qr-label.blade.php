<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <title>PETRO TRACK - {{ $vehicle->plate }}</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap');
        * { box-sizing: border-box; }
        body {
            font-family: 'Cairo', sans-serif;
            margin: 20px;
            color: #1e3a5f;
            background: #fff;
        }
        .label {
            border: 3px solid #1e3a5f;
            padding: 24px;
            max-width: 400px;
            text-align: center;
        }
        .card-logo {
            max-width: 180px;
            height: auto;
            margin: 0 auto 16px;
            display: block;
        }
        .org-name {
            font-weight: 600;
            color: #1e3a5f;
            font-size: 18px;
            margin: 12px 0;
        }
        .plate {
            font-size: 28px;
            font-weight: 700;
            color: #1e3a5f;
            letter-spacing: 2px;
            margin: 12px 0;
        }
        .qr-wrap {
            margin: 20px auto;
            padding: 12px;
            background: #fff;
            display: inline-block;
        }
        .qr-wrap svg {
            display: block;
        }
        .footer {
            margin-top: 12px;
            font-size: 12px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="label">
        <img src="{{ public_path('images/Asset 9-8.png') }}" alt="PETRO TRACK" class="card-logo" />
        <div class="org-name">{{ $vehicle->organization->name }}</div>
        @if($vehicle->organization->name_ar)
            <div class="org-name" style="font-size:16px;">{{ $vehicle->organization->name_ar }}</div>
        @endif
        <div class="plate">{{ $vehicle->plate }}</div>
        @if($vehicle->brand || $vehicle->model || $vehicle->fuel_type)
            <div style="font-size:14px;color:#444;margin:8px 0;">
                @if($vehicle->brand) {{ __('Brand') }}: {{ $vehicle->brand }} @endif
                @if($vehicle->model) | {{ __('Model') }}: {{ $vehicle->model }} @endif
                @if($vehicle->fuel_type) | {{ __('Fuel type') }}: {{ $vehicle->fuel_type === 'diesel' ? __('Diesel') : __('Petrol') }} @endif
            </div>
        @endif
        <div class="qr-wrap">{!! $qrSvg !!}</div>
        <div class="footer">{{ __('messages.app_name') }} &middot; {{ config('app.name') }}</div>
    </div>
</body>
</html>
