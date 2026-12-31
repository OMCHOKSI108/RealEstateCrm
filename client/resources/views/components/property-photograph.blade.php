@props(['photo' => null, 'address' => '', 'priority' => false])
@if($photo)
    <img src="{{ $photo->url }}" alt="{{ $photo->caption ?: $address }}" width="1200" height="750" loading="{{ $priority ? 'eager' : 'lazy' }}" decoding="async">
@else
    <div class="editorial-photo-placeholder">
        <svg viewBox="0 0 80 80" fill="none" stroke="currentColor" aria-hidden="true"><path d="M8 68h64M16 68V30l24-17 24 17v38M30 68V44h20v24M10 34l30-21 30 21M25 31h8v7h-8m22-7h8v7h-8"/></svg>
        <span class="editorial-kicker">{{ __('Photography forthcoming') }}</span>
    </div>
@endif
