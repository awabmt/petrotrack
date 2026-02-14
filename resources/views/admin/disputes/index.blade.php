@extends('layouts.dashboard')

@section('title', __('Disputes'))
@section('page-title', __('Disputes'))
@php $dashboardHomeRoute = 'admin.dashboard'; @endphp

@section('sidebar')
    @include('admin.partials.sidebar')
@endsection

@section('content')
<div class="card">
    <div class="card-header">{{ __('Disputes') }}</div>
    <table><thead><tr><th>{{ __('ID') }}</th><th>{{ __('Transaction') }}</th><th>{{ __('Status') }}</th><th>{{ __('Date') }}</th></tr></thead><tbody>
@foreach($disputes as $d)<tr><td>{{ $d->id }}</td><td>#{{ $d->fuel_transaction_id }} {{ $d->fuelTransaction->vehicle->plate ?? '' }}</td><td>{{ $d->status }}</td><td>{{ $d->created_at->format('Y-m-d') }}</td></tr>@endforeach
</tbody></table>{{ $disputes->links() }}</div>
@endsection
