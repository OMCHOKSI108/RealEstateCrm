@props(['id', 'value' => 'UTC', 'required' => false])
@php
    $selectedTimezone = old('timezone', $value);
    $identifiers = timezone_identifiers_list();
    if (!in_array($selectedTimezone, $identifiers, true) && in_array($selectedTimezone, timezone_identifiers_list(\DateTimeZone::ALL_WITH_BC), true)) {
        $identifiers[] = $selectedTimezone;
    }
    $instant = new \DateTimeImmutable('now', new \DateTimeZone('UTC'));
@endphp
<div data-timezone-picker>
    <label for="{{ $id }}-search" class="visually-hidden">{{ __('Search timezones by city or UTC offset') }}</label>
    <input id="{{ $id }}-search" type="search" class="form-control mb-2" placeholder="{{ __('Search city or offset, e.g. Kolkata, +5:30') }}" autocomplete="off" aria-controls="{{ $id }}">
    <select id="{{ $id }}" name="timezone" {{ $attributes->class(['form-select']) }} @required($required) aria-describedby="{{ $id }}-help {{ $id }}-empty">
        @foreach($identifiers as $timezone)
            @php
                $seconds = (new \DateTimeZone($timezone))->getOffset($instant);
                $offset = sprintf('%s%02d:%02d', $seconds < 0 ? '-' : '+', intdiv(abs($seconds), 3600), intdiv(abs($seconds) % 3600, 60));
            @endphp
            <option value="{{ $timezone }}" @selected($selectedTimezone === $timezone)>UTC{{ $offset }} — {{ str_replace('_', ' ', $timezone) }}</option>
        @endforeach
    </select>
    <div id="{{ $id }}-help" class="form-hint">{{ __('Current UTC offsets; daylight saving changes automatically.') }}</div>
    <div id="{{ $id }}-empty" class="form-hint" role="status" hidden>{{ __('No matching timezones. Your current selection is kept.') }}</div>
</div>
@once
    <script src="{{ asset('js/timezone-picker.js') }}" defer></script>
@endonce
