@php
    $isEdit = isset($plan) && $plan->exists;
    $priceSdg = $isEdit ? ($plan->price_sdg / 100) : old('price_sdg', '');
    $meta = $plan->limits_metadata ?? [];
@endphp

@csrf
@if($isEdit) @method('PUT') @endif

<div class="form-grid">
    <div class="form-group">
        <label for="name">{{ __('Name') }} <span class="required">*</span></label>
        <input type="text" id="name" name="name" value="{{ old('name', $plan->name ?? '') }}" required
               class="form-control" placeholder="e.g. Starter" maxlength="255">
        @error('name')<p class="form-error">{{ $message }}</p>@enderror
    </div>
    <div class="form-group">
        <label for="name_ar">{{ __('Name (Arabic)') }}</label>
        <input type="text" id="name_ar" name="name_ar" value="{{ old('name_ar', $plan->name_ar ?? '') }}"
               class="form-control" placeholder="مثال: البداية" maxlength="255">
        @error('name_ar')<p class="form-error">{{ $message }}</p>@enderror
    </div>
</div>

<div class="form-group">
    <label for="slug">{{ __('Slug') }}</label>
    <input type="text" id="slug" name="slug" value="{{ old('slug', $plan->slug ?? '') }}"
           class="form-control" placeholder="{{ __('Leave empty to generate from name') }}">
    @error('slug')<p class="form-error">{{ $message }}</p>@enderror
</div>

<div class="form-grid two-cols">
    <div class="form-group">
        <label for="duration_days">{{ __('Duration (days)') }} <span class="required">*</span></label>
        <input type="number" id="duration_days" name="duration_days" value="{{ old('duration_days', $plan->duration_days ?? 30) }}" required
               min="1" max="3660" class="form-control">
        @error('duration_days')<p class="form-error">{{ $message }}</p>@enderror
    </div>
    <div class="form-group">
        <label for="price_sdg">{{ __('Price (SDG)') }} <span class="required">*</span></label>
        <input type="number" id="price_sdg" name="price_sdg" value="{{ old('price_sdg', $priceSdg) }}" required
               min="0" step="0.01" class="form-control" placeholder="300">
        @error('price_sdg')<p class="form-error">{{ $message }}</p>@enderror
    </div>
</div>

<div class="form-grid two-cols">
    <div class="form-group">
        <label for="vehicle_limit">{{ __('Vehicle limit') }}</label>
        <input type="number" id="vehicle_limit" name="vehicle_limit" value="{{ old('vehicle_limit', $plan->vehicle_limit ?? '') }}"
               min="0" class="form-control" placeholder="{{ __('Unlimited') }}">
        <p class="form-hint">{{ __('Leave empty for unlimited.') }}</p>
        @error('vehicle_limit')<p class="form-error">{{ $message }}</p>@enderror
    </div>
    <div class="form-group">
        <label for="user_limit">{{ __('User limit') }}</label>
        <input type="number" id="user_limit" name="user_limit" value="{{ old('user_limit', $plan->user_limit ?? '') }}"
               min="0" class="form-control" placeholder="{{ __('Unlimited') }}">
        @error('user_limit')<p class="form-error">{{ $message }}</p>@enderror
    </div>
</div>

<div class="form-group">
    <label class="form-check">
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $plan->is_active ?? true) ? 'checked' : '' }}>
        <span>{{ __('Active') }}</span>
    </label>
    @error('is_active')<p class="form-error">{{ $message }}</p>@enderror
</div>

<fieldset class="form-fieldset">
    <legend>{{ __('Privileges') }}</legend>
    <div class="form-check-group">
        <label class="form-check">
            <input type="checkbox" name="can_export_pdf" value="1" {{ old('can_export_pdf', $meta['can_export_pdf'] ?? false) ? 'checked' : '' }}>
            <span>{{ __('Export PDF reports') }}</span>
        </label>
        <label class="form-check">
            <input type="checkbox" name="can_export_excel" value="1" {{ old('can_export_excel', $meta['can_export_excel'] ?? false) ? 'checked' : '' }}>
            <span>{{ __('Export Excel reports') }}</span>
        </label>
        <label class="form-check">
            <input type="checkbox" name="api_access" value="1" {{ old('api_access', $meta['api_access'] ?? false) ? 'checked' : '' }}>
            <span>{{ __('API access') }}</span>
        </label>
    </div>
    <div class="form-group">
        <label for="support_level">{{ __('Support level') }}</label>
        <select id="support_level" name="support_level" class="form-control">
            <option value="email" {{ old('support_level', $meta['support_level'] ?? 'email') === 'email' ? 'selected' : '' }}>{{ __('Email') }}</option>
            <option value="priority" {{ old('support_level', $meta['support_level'] ?? '') === 'priority' ? 'selected' : '' }}>{{ __('Priority support') }}</option>
            <option value="dedicated" {{ old('support_level', $meta['support_level'] ?? '') === 'dedicated' ? 'selected' : '' }}>{{ __('Dedicated support') }}</option>
        </select>
    </div>
</fieldset>

<div class="form-actions">
    <button type="submit" class="btn-primary">{{ $isEdit ? __('Save') : __('Create') }}</button>
    <a href="{{ route('admin.plans.index') }}" class="btn-secondary">{{ __('Back to plans') }}</a>
</div>
