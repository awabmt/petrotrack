@extends('layouts.dashboard')

@section('title', __('Stations statement'))
@section('page-title', __('Stations statement'))
@php $dashboardHomeRoute = 'admin.dashboard'; @endphp

@section('sidebar')
    @include('admin.partials.sidebar')
@endsection

@section('content')
<div class="card">
    <div class="card-header">{{ __('Stations statement') }}</div>
    <table>
        <thead>
            <tr>
                <th>{{ __('Station') }}</th>
                <th>{{ __('Wallet balance') }}</th>
                <th>{{ __('Pending settlements') }}</th>
                <th>{{ __('Actions') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach($stationsWithWallet as $row)
            <tr>
                <td>
                    <strong>{{ $row->station->name ?? $row->station->name_ar ?? '—' }}</strong>
                    <div style="font-size: 0.85rem; color: var(--petro-muted);">{{ $row->station->station_code ?? '' }}</div>
                </td>
                <td style="font-weight: 700;">{{ number_format($row->balance / 100) }} SDG</td>
                <td>
                    @if($row->pending_settlements > 0)
                    <span style="color: #92400e; font-weight: 700;">{{ number_format($row->pending_settlements / 100) }} SDG</span>
                    @else
                    —
                    @endif
                </td>
                <td>
                    <a href="{{ route('admin.reports.station', $row->station) }}" class="btn btn-sm btn-secondary">{{ __('View statement') }}</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
