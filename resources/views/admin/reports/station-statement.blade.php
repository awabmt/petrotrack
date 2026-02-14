@extends('layouts.dashboard')

@section('title', __('Statement') . ' - ' . ($station->name ?? $station->name_ar ?? '#' . $station->id))
@section('page-title', __('Statement') . ' - ' . ($station->name ?? $station->name_ar ?? '#' . $station->id))
@php $dashboardHomeRoute = 'admin.dashboard'; @endphp

@section('sidebar')
    @include('admin.partials.sidebar')
@endsection

@section('content')
<a href="{{ route('admin.reports.stations') }}" style="display: inline-flex; align-items: center; gap: 0.35rem; margin-bottom: 1.25rem; color: var(--petro-muted); text-decoration: none; font-weight: 600;">← {{ __('Back to stations statement') }}</a>

<div class="card" style="margin-bottom: 1.5rem;">
    <div class="card-header">{{ $station->name ?? $station->name_ar ?? __('Station') }} - {{ __('Account summary') }}</div>
    <div style="display: flex; flex-wrap: wrap; gap: 2rem; padding: 1rem 0;">
        <div>
            <div style="font-size: 0.85rem; color: var(--petro-muted);">{{ __('Wallet balance') }}</div>
            <div style="font-size: 1.5rem; font-weight: 800; color: var(--petro-primary);">{{ number_format($wallet->balance / 100) }} SDG</div>
        </div>
        <div>
            <div style="font-size: 0.85rem; color: var(--petro-muted);">{{ __('Code') }}</div>
            <div style="font-size: 1.25rem; font-weight: 700;">{{ $station->station_code ?? '—' }}</div>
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
    <div class="card-header">{{ __('Settlement requests') }}</div>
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
            @forelse($settlements as $s)
            <tr>
                <td><a href="{{ route('admin.settlements.show', $s) }}">#{{ $s->id }}</a></td>
                <td>{{ number_format($s->amount / 100) }} SDG</td>
                <td>
                    @php $badge = match($s->status) { 'pending' => 'pending', 'approved' => 'approved', 'paid' => 'approved', default => 'rejected' }; @endphp
                    <span class="badge badge-{{ $badge }}">{{ __(ucfirst($s->status)) }}</span>
                </td>
                <td>{{ $s->created_at->format('Y-m-d H:i') }}</td>
            </tr>
            @empty
            <tr><td colspan="4" style="text-align: center; padding: 2rem; color: var(--petro-muted);">{{ __('No settlements.') }}</td></tr>
            @endforelse
        </tbody>
    </table>
    {{ $settlements->links() }}
</div>
@endsection
