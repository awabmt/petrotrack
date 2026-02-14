@extends('layouts.dashboard')

@section('title', __('Station requests'))
@section('page-title', __('Station requests'))
@php $dashboardHomeRoute = 'admin.dashboard'; @endphp

@section('sidebar')
    @include('admin.partials.sidebar')
@endsection

@section('content')
<div class="card">
    <div class="card-header" style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem;">
        <span>{{ __('Station requests') }}</span>
        <div style="display: flex; gap: 0.5rem;">
            <a href="{{ route('admin.station-requests.index') }}" class="btn btn-sm {{ !request('status') ? 'btn-primary' : 'btn-secondary' }}">{{ __('All') }}</a>
            <a href="{{ route('admin.station-requests.index', ['status' => 'pending']) }}" class="btn btn-sm {{ request('status') === 'pending' ? 'btn-primary' : 'btn-secondary' }}">{{ __('Pending') }}</a>
            <a href="{{ route('admin.station-requests.index', ['status' => 'approved']) }}" class="btn btn-sm {{ request('status') === 'approved' ? 'btn-primary' : 'btn-secondary' }}">{{ __('Approved') }}</a>
            <a href="{{ route('admin.station-requests.index', ['status' => 'rejected']) }}" class="btn btn-sm {{ request('status') === 'rejected' ? 'btn-primary' : 'btn-secondary' }}">{{ __('Rejected') }}</a>
        </div>
    </div>
    <table>
        <thead>
            <tr>
                <th>{{ __('Order number') }}</th>
                <th>{{ __('Station name') }}</th>
                <th>{{ __('Email') }}</th>
                <th>{{ __('Status') }}</th>
                <th>{{ __('Date') }}</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($requests as $r)
            <tr>
                <td>{{ $r->order_number }}</td>
                <td>{{ $r->station_name }}{{ $r->station_name_ar ? ' / ' . $r->station_name_ar : '' }}</td>
                <td>{{ $r->email }}</td>
                <td><span class="badge badge-{{ $r->status === 'pending' ? 'pending' : ($r->status === 'approved' ? 'approved' : 'rejected') }}">{{ __(ucfirst($r->status)) }}</span></td>
                <td>{{ $r->created_at->format('Y-m-d H:i') }}</td>
                <td><a href="{{ route('admin.station-requests.show', $r) }}" class="btn btn-primary">{{ __('View') }}</a></td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align: center; padding: 2rem; color: var(--petro-muted);">{{ __('No station requests found.') }}</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    {{ $requests->links() }}
</div>
@endsection
