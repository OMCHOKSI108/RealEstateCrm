@props(['person'])
@if($person->avatar_path)
    <img src="{{ asset('storage/' . $person->avatar_path) }}" alt="" width="36" height="36" class="crm-person-avatar me-2" loading="lazy" decoding="async">
@endif
