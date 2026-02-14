@extends('layouts.dashboard')

@section('title', __('Statement') . ' - ' . ($organization->name ?? $organization->name_ar ?? '#' . $organization->id))
@section('page-title', __('Statement') . ' - ' . ($organization->name ?? $organization->name_ar ?? '#' . $organization->id))
@php $dashboardHomeRoute = 'admin.dashboard'; @endphp

@section('sidebar')
    @include('admin.partials.sidebar')
@endsection

@section('content')
<a href="{{ route('admin.reports.customers') }}" style="display: inline-flex; align-items: center; gap: 0.35rem; margin-bottom: 1.25rem; color: var(--petro-muted); text-decoration: none; font-weight: 600;">← {{ __('Back to customers statement') }}</a>

<div class="card" style="margin-bottom: 1.5rem;">
    <div class="card-header">{{ $organization->name ?? $organization->name_ar ?? __('Customer') }} - {{ __('Account summary') }}</div>
    <div style="display: flex; flex-wrap: wrap; gap: 2rem; padding: 1rem 0;">
        <div>
            <div style="font-size: 0.85rem; color: var(--petro-muted);">{{ __('Wallet balance') }}</div>
            <div style="font-size: 1.5rem; font-weight: 800; color: var(--petro-primary);">{{ number_format($wallet->balance / 100) }} SDG</div>
        </div>
        <div>
            <div style="font-size: 0.85rem; color: var(--petro-muted);">{{ __('Code') }}</div>
            <div style="font-size: 1.25rem; font-weight: 700;">{{ $organization->company_code ?? '—' }}</div>
        </div>
        <div>
            <div style="font-size: 0.85rem; color: var(--petro-muted);">{{ __('Vehicles') }}</div>
            <div style="font-size: 1.25rem; font-weight: 700;">{{ $organization->vehicles()->count() }}</div>
        </div>
    </div>
</div>

<div class="card" style="margin-bottom: 1.5rem;">
    <div class="card-header">{{ __('Wallet transactions') }}</div>
    <table>
        <thead>
            <tr>
                <th>{{ __('Date') }}</th>
                <th>{{ __('Type') }}</th>
                <th>{{ __('Description') }}</th>
                <th>{{ __('Amount') }}</th>
                <th>{{ __('Balance after') }}</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $t)
            <tr>
                <td>{{ $t->created_at->format('Y-m-d H:i') }}</td>
                <td>{{ $t->type }}</td>
                <td>{{ $t->description ?? '—' }}</td>
                <td style="font-weight: 700; {{ $t->direction === 'credit' ? 'color: #065f46;' : 'color: #991b1b;' }}">
                    {{ $t->direction === 'credit' ? '+' : '-' }}{{ number_format($t->amount / 100) }} SDG
                </td>
                <td>{{ number_format($t->balance_after / 100) }} SDG</td>
            </tr>
            @empty
            <tr><td colspan="5" style="text-align: center; padding: 2rem; color: var(--petro-muted);">{{ __('No transactions.') }}</td></tr>
            @endforelse
        </tbody>
    </table>
    {{ $transactions->links() }}
</div>

<div class="card">
    <div class="card-header">{{ __('Deposit requests') }}</div>
    <table>
        <thead>
            <tr>
                <th>{{ __('ID') }}</th>
                <th>{{ __('Amount') }}</th>
                <th>{{ __('Status') }}</th>
                <th>{{ __('Date') }}</th>
            </tr>
        </thead>
        <tbody>
            @forelse($deposits as $d)
            <tr>
                <td><a href="{{ route('admin.deposits.show', $d) }}">#{{ $d->id }}</a></td>
                <td>{{ number_format($d->amount / 100) }} SDG</td>
                <td>
                    @php $badge = match($d->status) { 'pending' => 'pending', 'approved' => 'approved', default => 'rejected' }; @endphp
                    <span class="badge badge-{{ $badge }}">{{ __(ucfirst($d->status)) }}</span>
                </td>
                <td>{{ $d->created_at->format('Y-m-d H:i') }}</td>
            </tr>
            @empty
            <tr><td colspan="4" style="text-align: center; padding: 2rem; color: var(--petro-muted);">{{ __('No deposits.') }}</td></tr>
            @endforelse
        </tbody>
    </table>
    {{ $deposits->links() }}
</div>
@endsection
