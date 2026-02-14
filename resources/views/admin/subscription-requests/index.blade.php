@extends('layouts.dashboard')

@section('title', __('Subscription requests'))
@section('page-title', __('Subscription requests'))
@php $dashboardHomeRoute = 'admin.dashboard'; @endphp

@section('sidebar')
    @include('admin.partials.sidebar')
@endsection

@section('content')
<div class="card">
    <div class="card-header">{{ __('Subscription requests') }}</div>
    <table>
        <thead>
            <tr><th>{{ __('Order number') }}</th><th>{{ __('Email') }}</th><th>{{ __('Plan') }}</th><th>{{ __('Status') }}</th><th>{{ __('Date') }}</th><th></th></tr>
        </thead>
        <tbody>
            @foreach($requests as $r)
            <tr>
                <td>{{ $r->order_number }}</td>
                <td>{{ $r->email }}</td>
                <td>{{ $r->plan->name ?? '-' }}</td>
                <td><span class="badge badge-{{ $r->status === 'pending' ? 'pending' : ($r->status === 'approved' ? 'approved' : 'rejected') }}">{{ $r->status }}</span></td>
                <td>{{ $r->created_at->format('Y-m-d H:i') }}</td>
                <td><a href="{{ route('admin.subscription-requests.show', $r) }}" class="btn btn-primary">{{ __('View') }}</a></td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{ $requests->links() }}
</div>
@endsection
