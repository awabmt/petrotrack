@extends('layouts.dashboard')

@section('title', __('Settlements'))
@section('page-title', __('Settlements'))
@php $dashboardHomeRoute = 'admin.dashboard'; @endphp

@section('sidebar')
    @include('admin.partials.sidebar')
@endsection

@section('content')
<div class="card" style="margin-bottom: 1.5rem; background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%); border: 2px solid #f59e0b;">
    <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem;">
        <div>
            <strong style="font-size: 1.1rem; color: #92400e;">{{ __('Amounts requested by stations') }}</strong>
            <div style="font-size: 1.75rem; font-weight: 800; color: #78350f; margin-top: 0.35rem;">{{ number_format($pendingAmount / 100) }} SDG</div>
            <div style="font-size: 0.9rem; color: #92400e; margin-top: 0.25rem;">{{ $pendingCount }} {{ __('Pending settlements') }}</div>
        </div>
        <a href="{{ route('admin.settlements.index') }}?status=pending" class="btn btn-primary">{{ __('View all') }}</a>
    </div>
</div>
@if(session('success'))
    <div class="alert alert-success" style="margin-bottom: 1.5rem;">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-danger" style="margin-bottom: 1.5rem;">{{ session('error') }}</div>
@endif

<div class="card">
    <div class="card-header">{{ __('Settlements') }}</div>
    <table>
        <thead>
            <tr>
                <th>{{ __('ID') }}</th>
                <th>{{ __('Station') }}</th>
                <th>{{ __('Amount') }}</th>
                <th>{{ __('Status') }}</th>
                <th>{{ __('Date') }}</th>
                <th>{{ __('Actions') }}</th>
            </tr>
        </thead>
        <tbody>
        @foreach($settlements as $s)
        <tr>
            <td>{{ $s->id }}</td>
            <td>{{ $s->station->name ?? '-' }}</td>
            <td>{{ number_format($s->amount/100) }} SDG</td>
            <td>
                @php
                    $badgeClass = match($s->status) {
                        'pending' => 'pending',
                        'approved', 'paid' => 'approved',
                        default => 'rejected',
                    };
                @endphp
                <span class="badge badge-{{ $badgeClass }}">
                    @if($s->status === 'pending') {{ __('Pending') }}
                    @elseif($s->status === 'approved' || $s->status === 'paid') {{ __(ucfirst($s->status)) }}
                    @else {{ __('Rejected') }}
                    @endif
                </span>
            </td>
            <td>{{ $s->created_at->format('Y-m-d H:i') }}</td>
            <td>
                <a href="{{ route('admin.settlements.show', $s) }}" class="btn btn-sm btn-secondary">{{ __('View') }}</a>
            </td>
        </tr>
        @endforeach
        </tbody>
    </table>
    {{ $settlements->links() }}
</div>
@endsection
