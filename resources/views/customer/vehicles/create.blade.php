@extends('layouts.customer-dashboard')

@section('title', __('Add vehicle'))
@section('page-title', __('Add vehicle'))
@php $dashboardHomeRoute = 'customer.dashboard'; @endphp

@section('sidebar')
    @include('customer.partials.sidebar')
@endsection

@section('page-styles')
<style>
    .plate-inputs {
        display: flex;
        flex-direction: row;
        gap: 0.35rem;
        align-items: center;
    }
    .plate-inputs .plate-cell {
        width: 2.5rem;
        height: 2.75rem;
        text-align: center;
        font-size: 1.25rem;
        font-weight: 700;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        font-family: 'Cairo', sans-serif;
        letter-spacing: 0.05em;
    }
    .plate-inputs .plate-cell:focus {
        outline: none;
        border-color: var(--petro-accent);
        box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.2);
    }
    .plate-inputs .plate-cell::placeholder {
        font-size: 0.6rem;
        opacity: 0;
    }
    .plate-inputs .plate-letter { text-transform: uppercase; }
    [dir="rtl"] .plate-inputs .plate-letter { direction: ltr; }
</style>
@endsection

@section('content')
<div class="card" style="max-width: 560px;">
    <div class="card-header">{{ __('Add vehicle') }}</div>
    <p class="text-muted" style="margin: 0 0 1.25rem; font-size: 0.95rem;">{{ __('Fill in the vehicle details. Plate is required. Limits are optional.') }}</p>
    <form id="vehicle-create-form" action="{{ route('customer.vehicles.store') }}" method="POST">
        @csrf
        <input type="hidden" name="plate" id="plate_hidden" value="{{ old('plate') }}" required>
        <div class="form-group">
            <label>{{ __('Plate') }} *</label>
            <div class="plate-inputs" role="group" aria-label="{{ __('Vehicle plate: 3 letters + 4 numbers') }}">
                @php
                    $oldPlate = old('plate', '');
                    $letters = preg_match('/^([A-Za-z\x{0600}-\x{06FF}\s]{0,3})/u', $oldPlate, $m) ? preg_replace('/\s/', '', $m[1]) : '';
                    $letters = mb_substr($letters, 0, 3);
                    $digits = preg_replace('/\D/', '', $oldPlate);
                    $digits = substr($digits, 0, 4);
                    $p1 = mb_substr($letters, 0, 1); $p2 = mb_substr($letters, 1, 1); $p3 = mb_substr($letters, 2, 1);
                    $p4 = strlen($digits) >= 1 ? $digits[0] : ''; $p5 = strlen($digits) >= 2 ? $digits[1] : ''; $p6 = strlen($digits) >= 3 ? $digits[2] : ''; $p7 = strlen($digits) >= 4 ? $digits[3] : '';
                @endphp
                <input type="text" id="plate_1" class="plate-cell plate-letter" maxlength="1" inputmode="text" autocomplete="off" value="{{ $p1 }}" data-next="plate_2" data-prev="" placeholder="{{ __('Letter') }} 1" aria-label="{{ __('Plate letter 1') }}">
                <input type="text" id="plate_2" class="plate-cell plate-letter" maxlength="1" inputmode="text" autocomplete="off" value="{{ $p2 }}" data-next="plate_3" data-prev="plate_1" placeholder="{{ __('Letter') }} 2" aria-label="{{ __('Plate letter 2') }}">
                <input type="text" id="plate_3" class="plate-cell plate-letter" maxlength="1" inputmode="text" autocomplete="off" value="{{ $p3 }}" data-next="plate_4" data-prev="plate_2" placeholder="{{ __('Letter') }} 3" aria-label="{{ __('Plate letter 3') }}">
                <input type="text" id="plate_4" class="plate-cell plate-digit" maxlength="1" inputmode="numeric" pattern="[0-9]*" autocomplete="off" value="{{ $p4 }}" data-next="plate_5" data-prev="plate_3" placeholder="{{ __('Num') }} 1" aria-label="{{ __('Plate digit 1') }}">
                <input type="text" id="plate_5" class="plate-cell plate-digit" maxlength="1" inputmode="numeric" pattern="[0-9]*" autocomplete="off" value="{{ $p5 }}" data-next="plate_6" data-prev="plate_4" placeholder="{{ __('Num') }} 2" aria-label="{{ __('Plate digit 2') }}">
                <input type="text" id="plate_6" class="plate-cell plate-digit" maxlength="1" inputmode="numeric" pattern="[0-9]*" autocomplete="off" value="{{ $p6 }}" data-next="plate_7" data-prev="plate_5" placeholder="{{ __('Num') }} 3" aria-label="{{ __('Plate digit 3') }}">
                <input type="text" id="plate_7" class="plate-cell plate-digit" maxlength="1" inputmode="numeric" pattern="[0-9]*" autocomplete="off" value="{{ $p7 }}" data-next="" data-prev="plate_6" placeholder="{{ __('Num') }} 4" aria-label="{{ __('Plate digit 4') }}">
            </div>
            <p class="text-muted" style="font-size: 0.8rem; margin-top: 0.35rem;">{{ __('3 letters + 4 numbers') }}</p>
            @error('plate')<span class="text-danger" style="font-size: 0.85rem;">{{ $message }}</span>@enderror
        </div>
        <div class="form-group">
            <label for="type">{{ __('Type') }}</label>
            <input id="type" type="text" name="type" class="form-control" value="{{ old('type') }}" placeholder="{{ __('Vehicle type (e.g. car, truck)') }}">
        </div>
        <div class="form-group">
            <label for="brand">{{ __('Brand') }}</label>
            <input id="brand" type="text" name="brand" class="form-control" value="{{ old('brand') }}" placeholder="{{ __('Vehicle brand') }}">
        </div>
        <div class="form-group">
            <label for="model">{{ __('Model') }}</label>
            <input id="model" type="text" name="model" class="form-control" value="{{ old('model') }}" placeholder="{{ __('Vehicle model / year') }}">
        </div>
        <div class="form-group">
            <label for="fuel_type">{{ __('Fuel type') }}</label>
            <select id="fuel_type" name="fuel_type" class="form-control">
                <option value="">{{ __('Select fuel type') }}</option>
                @foreach(\App\Models\Vehicle::fuelTypeOptions() as $value => $label)
                <option value="{{ $value }}" {{ old('fuel_type') === $value ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label for="daily_limit">{{ __('Daily limit (SDG)') }}</label>
            <input id="daily_limit" type="number" name="daily_limit" class="form-control" min="0" value="{{ old('daily_limit', 0) }}" placeholder="0">
            <span class="text-muted" style="font-size: 0.8rem;">{{ __('Optional. Leave 0 for no limit.') }}</span>
        </div>
        <div class="form-group">
            <label for="monthly_limit">{{ __('Monthly limit (SDG)') }}</label>
            <input id="monthly_limit" type="number" name="monthly_limit" class="form-control" min="0" value="{{ old('monthly_limit', 0) }}" placeholder="0">
            <span class="text-muted" style="font-size: 0.8rem;">{{ __('Optional. Leave 0 for no limit.') }}</span>
        </div>
        <div class="form-group">
            <label for="per_transaction_limit">{{ __('Per transaction limit (SDG)') }}</label>
            <input id="per_transaction_limit" type="number" name="per_transaction_limit" class="form-control" min="0" value="{{ old('per_transaction_limit', 0) }}" placeholder="0">
            <span class="text-muted" style="font-size: 0.8rem;">{{ __('Optional. Leave 0 for no limit.') }}</span>
        </div>
        <button type="submit" class="btn btn-primary">{{ __('Create') }}</button>
        <a href="{{ route('customer.vehicles.index') }}" class="btn btn-secondary" style="margin-inline-start: 0.5rem;">{{ __('Cancel') }}</a>
    </form>
</div>

<script>
(function() {
    var form = document.getElementById('vehicle-create-form');
    var hidden = document.getElementById('plate_hidden');
    var cells = [
        document.getElementById('plate_1'),
        document.getElementById('plate_2'),
        document.getElementById('plate_3'),
        document.getElementById('plate_4'),
        document.getElementById('plate_5'),
        document.getElementById('plate_6'),
        document.getElementById('plate_7')
    ];
    var letterRegex = /^[A-Za-z\u0600-\u06FF]$/;
    var digitRegex = /^[0-9]$/;

    function buildPlate() {
        var s = cells.map(function(c) { return (c && c.value) ? c.value.trim() : ''; }).join('');
        hidden.value = s;
        return s;
    }

    function isLetterField(i) { return i >= 0 && i <= 2; }
    function isDigitField(i) { return i >= 3 && i <= 6; }

    cells.forEach(function(cell, i) {
        if (!cell) return;
        cell.addEventListener('input', function() {
            var v = this.value;
            if (v.length === 0) {
                buildPlate();
                return;
            }
            var ch = v[v.length - 1];
            if (isLetterField(i)) {
                if (!letterRegex.test(ch)) {
                    this.value = this.value.replace(/[^A-Za-z\u0600-\u06FF]/g, '');
                    ch = this.value[this.value.length - 1];
                }
                if (ch) this.value = ch;
            } else {
                if (!digitRegex.test(ch)) {
                    this.value = this.value.replace(/\D/g, '');
                    ch = this.value[this.value.length - 1];
                }
                if (ch) this.value = ch;
            }
            buildPlate();
            var nextId = this.getAttribute('data-next');
            if (nextId && (isLetterField(i) ? letterRegex.test(ch) : digitRegex.test(ch))) {
                var next = document.getElementById(nextId);
                if (next) { next.focus(); next.select && next.select(); }
            }
        });
        cell.addEventListener('keydown', function(e) {
            if (e.key === 'Backspace' && this.value === '') {
                var prevId = this.getAttribute('data-prev');
                if (prevId) {
                    e.preventDefault();
                    var prev = document.getElementById(prevId);
                    if (prev) { prev.focus(); prev.value = ''; buildPlate(); }
                }
            }
        });
        cell.addEventListener('paste', function(e) {
            e.preventDefault();
            var pasted = (e.clipboardData || window.clipboardData).getData('text').replace(/\s/g, '');
            var letters = pasted.replace(/[^A-Za-z\u0600-\u06FF]/g, '').slice(0, 3);
            var digits = pasted.replace(/[^0-9]/g, '').slice(0, 4);
            var j = 0;
            letters.split('').forEach(function(c) { if (cells[j]) cells[j].value = c; j++; });
            digits.split('').forEach(function(c) { if (cells[j]) cells[j].value = c; j++; });
            for (var k = j; k < 7; k++) { if (cells[k]) cells[k].value = ''; }
            buildPlate();
            if (j > 0 && j < 7) cells[j].focus(); else if (j >= 7) cells[6].focus();
        });
    });

    form.addEventListener('submit', function() {
        buildPlate();
    });
    buildPlate();
})();
</script>
@endsection
