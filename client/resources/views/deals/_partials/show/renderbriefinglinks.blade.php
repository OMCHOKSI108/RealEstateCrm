
document.getElementById('stage-form').addEventListener('submit', function(e) {
    e.preventDefault();
    const stage = document.getElementById('stage-select').value;
    fetch('{{ url("/pipeline") }}/{{ $deal->id }}/stage', {
        method: 'PATCH',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json',
        },
        body: JSON.stringify({ stage: stage })
    }).then(r => r.json()).then(data => {
        if (data.success) location.reload();
    });
});

document.getElementById('deal-edit-form').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    const data = {};
    formData.forEach((val, key) => data[key] = val);

    fetch('{{ url("/pipeline") }}/{{ $deal->id }}', {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json',
        },
        body: JSON.stringify(data)
    }).then(r => r.json()).then(data => {
        if (data.success) location.reload();
    });
});

// Track recently viewed
if (window.trackRecentlyViewed) {
    window.trackRecentlyViewed('deal', {{ $deal->id }}, @json($deal->title ?? 'Deal #'.$deal->id), '{{ route("deals.show", $deal) }}');
}

@if(auth()->user()->tenant->ai_enabled)
@include('deals._partials.show.renderbriefinglinks-2')@include('deals._partials.show.applyaction')@include('deals._partials.show.ai-stage-advice-button')@endif
