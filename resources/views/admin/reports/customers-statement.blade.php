@extends('layouts.dashboard')

@section('title', __('Customers statement'))
@section('page-title', __('Customers statement'))
@php $dashboardHomeRoute = 'admin.dashboard'; @endphp

@section('sidebar')
    @include('admin.partials.sidebar')
@endsection

@section('content')
<div class="card">
    <div class="card-header">{{ __('Customers statement') }}</div>
    <table>
        <thead>
            <tr>
                <th>{{ __('Organization') }}</th>
                <th>{{ __('Code') }}</th>
                <th>{{ __('Vehicles') }}</th>
                <th>{{ __('Wallet balance') }}</th>
                <th>{{ __('Actions') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orgsWithWallet as $row)
            <tr>
                <td>
                    <strong>{{ $row->organization->name ?? $row->organization->name_ar ?? '—' }}</strong>
                </td>
                <td>{{ $row->organization->company_code ?? '—' }}</td>
                <td>{{ $row->organization->vehicles_count ?? 0 }}</td>
                <td style="font-weight: 700;">{{ number_format($row->balance / 100) }} SDG</td>
                <td>
                    <a href="{{ route('admin.reports.customer', $row->organization) }}" class="btn btn-sm btn-secondary">{{ __('View statement') }}</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
