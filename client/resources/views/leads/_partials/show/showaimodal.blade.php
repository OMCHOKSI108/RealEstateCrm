                body: document.getElementById('activity-body-' + id).value,
            })
        }).then(function(r) { return r.json(); }).then(function(data) {
            if (data.success) location.reload();
            else { saveBtn.disabled = false; saveBtn.textContent = '{{ __('Save') }}'; }
        }).catch(function() { saveBtn.disabled = false; saveBtn.textContent = '{{ __('Save') }}'; });
    });
});

// Activity delete buttons
document.querySelectorAll('.activity-delete-btn').forEach(function(btn) {
    btn.addEventListener('click', function() {
        if (!confirm('{{ __('Delete this activity? This cannot be undone.') }}')) return;
        var id = this.dataset.activityId;
        fetch('{{ url("/activities") }}/' + id, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json',
            }
        }).then(function(r) { return r.json(); }).then(function(data) {
            if (data.success) {
                var el = document.getElementById('activity-' + id);
                if (el) el.remove();
            }
        });
    });
});

document.querySelectorAll('.task-delete-btn').forEach(function(btn) {
    btn.addEventListener('click', function() {
        if (!confirm('{{ __('Delete this task?') }}')) return;
        const taskId = this.dataset.taskId;
        fetch('{{ url("/tasks") }}/' + taskId, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json',
            }
        }).then(r => r.json()).then(data => {
            if (data.success) location.reload();
        });
    });
});

@if(auth()->user()->tenant->ai_enabled)
@include('leads._partials.show.showaimodal-2')@include('leads._partials.show.copy-to-clipboard')@include('leads._partials.show.save-ai-result-as-activity-note')@include('leads._partials.show.renderbriefinglinks')@include('leads._partials.show.wire-click-to-fill-subject')@endif
