@extends('layouts.dashboard')

@section('title', __('Edit plan') . ': ' . $plan->name)
@section('page-title', __('Edit plan'))
@php $dashboardHomeRoute = 'admin.dashboard'; @endphp

@section('sidebar')
    @include('admin.partials.sidebar')
@endsection

@section('styles')
<style>
    .plan-form-page { max-width: 640px; margin: 0 auto; }
    .plan-form-page h1 { font-size: 1.5rem; font-weight: 800; color: var(--petro-primary); margin: 0 0 1.5rem; }
    .plan-form-card {
        background: var(--petro-white);
        border-radius: 20px;
        padding: 2rem;
        box-shadow: 0 4px 24px rgba(30, 58, 95, 0.06);
        border: 1px solid rgba(30, 58, 95, 0.06);
    }
    .plan-form-page .form-group { margin-bottom: 1.25rem; }
    .plan-form-page .form-group label { display: block; margin-bottom: 0.45rem; font-weight: 600; font-size: 0.9rem; color: var(--petro-text); }
    .plan-form-page .form-control { width: 100%; padding: 0.75rem 1rem; border: 2px solid #e2e8f0; border-radius: 12px; font-family: inherit; font-size: 0.95rem; }
    .plan-form-page .form-control:focus { outline: none; border-color: var(--petro-accent); }
    .plan-form-page .form-error { font-size: 0.85rem; color: #dc2626; margin-top: 0.35rem; }
    .plan-form-page .form-hint { font-size: 0.8rem; color: var(--petro-muted); margin-top: 0.35rem; }
    .plan-form-page .form-grid { display: grid; gap: 1rem; }
    .plan-form-page .form-grid.two-cols { grid-template-columns: 1fr 1fr; }
    @media (max-width: 540px) { .plan-form-page .form-grid.two-cols { grid-template-columns: 1fr; } }
    .plan-form-page .form-check { display: flex; align-items: center; gap: 0.5rem; cursor: pointer; font-weight: 500; }
    .plan-form-page .form-check input[type="checkbox"] { width: 1.1rem; height: 1.1rem; }
    .plan-form-page .form-check-group { display: flex; flex-direction: column; gap: 0.75rem; margin-bottom: 1rem; }
    .plan-form-page .form-fieldset { border: 1px solid rgba(30, 58, 95, 0.12); border-radius: 14px; padding: 1.25rem; margin: 1.5rem 0; }
    .plan-form-page .form-fieldset legend { font-weight: 700; font-size: 0.95rem; color: var(--petro-primary); padding: 0 0.5rem; }
    .plan-form-page .form-actions { display: flex; flex-wrap: wrap; gap: 0.75rem; margin-top: 1.75rem; padding-top: 1.25rem; border-top: 1px solid #eee; }
    .plan-form-page .btn-primary { padding: 0.7rem 1.5rem; border-radius: 12px; font-weight: 600; border: none; cursor: pointer; background: var(--petro-primary); color: #fff; text-decoration: none; font-size: 0.95rem; }
    .plan-form-page .btn-primary:hover { background: var(--petro-primary-dark); color: #fff; }
    .plan-form-page .btn-secondary { padding: 0.7rem 1.5rem; border-radius: 12px; font-weight: 600; background: #f1f5f9; color: var(--petro-text); text-decoration: none; font-size: 0.95rem; border: 1px solid #e2e8f0; }
    .plan-form-page .btn-secondary:hover { background: #e2e8f0; color: var(--petro-primary); }
    .plan-form-page .required { color: #dc2626; }
</style>
@endsection

@section('content')
<div class="plan-form-page">
    <h1>{{ __('Edit plan') }}: {{ $plan->name }}</h1>
    <div class="plan-form-card">
        <form action="{{ route('admin.plans.update', $plan) }}" method="POST">
            @include('admin.plans._form')
        </form>
    </div>
</div>
@endsection
