
// Quick-log buttons
document.querySelectorAll('.quick-log-btn').forEach(function(btn) {
    btn.addEventListener('click', function() {
        var type = this.dataset.type;
        // Expand the log activity section if collapsed
        var section = document.getElementById('section-log-activity');
        if (section && !section.classList.contains('show')) {
            var bsCollapse = new bootstrap.Collapse(section, { toggle: true });
        }
        // Set the activity type dropdown
        var typeSelect = document.getElementById('activity-type-select');
        if (typeSelect) {
            typeSelect.value = type;
        }
        // Focus the notes textarea
        var textarea = section ? section.querySelector('textarea[name="body"]') : null;
        if (textarea) {
            setTimeout(function() { textarea.focus(); }, 300);
        }
    });
});

// Shark Tank claim handler
var claimBtn = document.getElementById('claim-lead-btn');
if (claimBtn) {
    claimBtn.addEventListener('click', function() {
        var btn = this;
        btn.disabled = true;
        btn.textContent = '{{ __('Claiming...') }}';
        fetch('{{ url("/leads") }}/{{ $lead->id }}/claim', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json',
            }
        }).then(function(r) { return r.json(); }).then(function(data) {
            var alertEl = document.getElementById('claim-alert');
            var msgEl = document.getElementById('claim-alert-message');
            if (data.success) {
                alertEl.classList.remove('d-none', 'alert-danger');
                alertEl.classList.add('alert-success');
                msgEl.textContent = data.message || '{{ __('Lead claimed successfully! Reloading...') }}';
                btn.remove();
                setTimeout(function() { location.reload(); }, 1500);
            } else {
                alertEl.classList.remove('d-none', 'alert-success');
                alertEl.classList.add('alert-danger');
                msgEl.textContent = data.error || '{{ __('Failed to claim lead.') }}';
                btn.disabled = false;
                btn.textContent = '{{ __('Claim This Lead') }}';
            }
        }).catch(function() {
            var alertEl = document.getElementById('claim-alert');
            var msgEl = document.getElementById('claim-alert-message');
            alertEl.classList.remove('d-none', 'alert-success');
            alertEl.classList.add('alert-danger');
            msgEl.textContent = '{{ __('Network error. Please try again.') }}';
            btn.disabled = false;
            btn.textContent = '{{ __('Claim This Lead') }}';
        });
    });
}

document.querySelectorAll('.task-toggle').forEach(function(btn) {
    btn.addEventListener('click', function() {
        const taskId = this.dataset.taskId;
        fetch('{{ url("/tasks") }}/' + taskId + '/toggle', {
            method: 'PATCH',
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

// Activity edit buttons
document.querySelectorAll('.activity-edit-btn').forEach(function(btn) {
    btn.addEventListener('click', function() {
        var id = this.dataset.activityId;
        document.getElementById('activity-view-' + id).style.display = 'none';
        document.getElementById('activity-edit-' + id).style.display = 'block';
    });
});

// Activity cancel edit buttons
document.querySelectorAll('.activity-cancel-btn').forEach(function(btn) {
    btn.addEventListener('click', function() {
        var id = this.dataset.activityId;
        document.getElementById('activity-view-' + id).style.display = 'block';
        document.getElementById('activity-edit-' + id).style.display = 'none';
    });
});

// Activity save buttons
document.querySelectorAll('.activity-save-btn').forEach(function(btn) {
    btn.addEventListener('click', function() {
        var id = this.dataset.activityId;
        var saveBtn = this;
        saveBtn.disabled = true;
        saveBtn.textContent = '{{ __('Saving...') }}';
        fetch('{{ url("/activities") }}/' + id, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json',
            },
            body: JSON.stringify({
                subject: document.getElementById('activity-subject-' + id).value,
