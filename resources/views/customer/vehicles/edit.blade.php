@extends('layouts.customer-dashboard')
@section('title', __('Edit') . ' ' . $vehicle->plate)
@section('page-title', __('Edit') . ' ' . $vehicle->plate)
@php $dashboardHomeRoute = 'customer.dashboard'; @endphp
@section('sidebar')
    @include('customer.partials.sidebar')
@endsection

@section('page-styles')
<style>
    .edit-page { max-width: 700px; margin: 0 auto; }
    .edit-hero {
        background: linear-gradient(135deg, var(--petro-primary) 0%, #2a4a6f 100%);
        border-radius: 20px;
        padding: 1.5rem 2rem;
        margin-bottom: 1.75rem;
        color: #fff;
        box-shadow: 0 10px 40px rgba(30, 58, 95, 0.2);
    }
    .edit-hero h1 { font-size: 1.4rem; font-weight: 800; margin: 0; }
    .edit-hero .plate { font-family: ui-monospace, monospace; letter-spacing: 0.08em; }
    .edit-card {
        background: var(--petro-white);
        border-radius: 20px;
        padding: 2rem;
        box-shadow: 0 4px 24px rgba(30, 58, 95, 0.06);
        border: 1px solid rgba(30, 58, 95, 0.06);
    }
    .edit-card .form-group { margin-bottom: 1.25rem; }
    .edit-card .form-group label { display: block; margin-bottom: 0.45rem; font-weight: 600; font-size: 0.9rem; color: var(--petro-text); }
    .edit-card .form-control { width: 100%; padding: 0.75rem 1rem; border: 2px solid #e2e8f0; border-radius: 12px; font-size: 0.95rem; }
    .edit-card .form-control:focus { outline: none; border-color: var(--petro-accent); }
    .edit-card .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
    @media (max-width: 640px) { .edit-card .form-row { grid-template-columns: 1fr; } }
    .edit-card .btn-save { padding: 0.75rem 1.5rem; border-radius: 12px; font-weight: 700; font-size: 1rem; border: none; cursor: pointer; background: var(--petro-primary); color: #fff; }
    .edit-card .btn-save:hover { opacity: 0.95; }
    .edit-card .btn-back { margin-inline-end: 0.75rem; padding: 0.5rem 1rem; border-radius: 10px; font-weight: 600; text-decoration: none; background: var(--petro-light); color: var(--petro-primary); border: 1px solid rgba(30,58,95,0.12); }
</style>
@endsection

@section('content')
<div class="edit-page">
    <header class="edit-hero">
        <h1>{{ __('Edit') }} <span class="plate">{{ $vehicle->plate }}</span></h1>
    </header>

    <div class="edit-card">
        <form action="{{ route('customer.vehicles.update', $vehicle) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group"><label>{{ __('Plate') }}</label><input type="text" name="plate" class="form-control" value="{{ old('plate', $vehicle->plate) }}"></div>
            <div class="form-row">
                <div class="form-group"><label>{{ __('Type') }}</label><input type="text" name="type" class="form-control" value="{{ old('type', $vehicle->type) }}"></div>
                <div class="form-group">
                    <label>{{ __('Fuel type') }}</label>
                    <select name="fuel_type" class="form-control">
                        <option value="">{{ __('Select fuel type') }}</option>
                        @foreach(\App\Models\Vehicle::fuelTypeOptions() as $value => $label)
                        <option value="{{ $value }}" {{ old('fuel_type', $vehicle->fuel_type) === $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group"><label>{{ __('Brand') }}</label><input type="text" name="brand" class="form-control" value="{{ old('brand', $vehicle->brand) }}"></div>
                <div class="form-group"><label>{{ __('Model') }}</label><input type="text" name="model" class="form-control" value="{{ old('model', $vehicle->model) }}"></div>
            </div>
            <div class="form-row">
                <div class="form-group"><label>{{ __('Daily limit (SDG)') }}</label><input type="number" name="daily_limit" class="form-control" min="0" value="{{ old('daily_limit', $vehicle->daily_limit) }}" placeholder="0"></div>
                <div class="form-group"><label>{{ __('Monthly limit (SDG)') }}</label><input type="number" name="monthly_limit" class="form-control" min="0" value="{{ old('monthly_limit', $vehicle->monthly_limit) }}" placeholder="0"></div>
                <div class="form-group"><label>{{ __('Per transaction limit (SDG)') }}</label><input type="number" name="per_transaction_limit" class="form-control" min="0" value="{{ old('per_transaction_limit', $vehicle->per_transaction_limit) }}" placeholder="0"></div>
            </div>
            <div style="margin-top: 1.5rem; display: flex; align-items: center; gap: 0.5rem;">
                <a href="{{ route('customer.vehicles.show', $vehicle) }}" class="btn-back">{{ __('Cancel') }}</a>
                <button type="submit" class="btn-save">{{ __('Save') }}</button>
            </div>
        </form>
    </div>
</div>
@endsection
