        }
        btn.disabled = false;
        btn.textContent = '{{ __("Test Connection") }}';
    }).catch(function() {
        result.innerHTML = '<span class="badge bg-red-lt">{{ __("Network error.") }}</span>';
        btn.disabled = false;
        btn.textContent = '{{ __("Test Connection") }}';
    });
}

// SMS test
var testSmsBtn = document.getElementById('btn-test-sms');
if (testSmsBtn) {
    testSmsBtn.addEventListener('click', function() {
        var phone = prompt('{{ __("Enter a phone number to send a test SMS (E.164 format, e.g. +1234567890):") }}');
        if (!phone) return;

        testSmsBtn.disabled = true;
        testSmsBtn.textContent = '{{ __("Sending...") }}';

        fetch('{{ route("settings.testSms") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
            },
            body: JSON.stringify({ to: phone })
        }).then(function(r) { return r.json(); }).then(function(data) {
            if (typeof window.showToast === 'function') {
                window.showToast(data.message, data.success ? 'success' : 'danger');
            } else {
                console[data.success ? 'log' : 'error'](data.message);
            }
            testSmsBtn.disabled = false;
            testSmsBtn.textContent = '{{ __("Send Test SMS") }}';
        }).catch(function() {
            if (typeof window.showToast === 'function') {
                window.showToast('{{ __("Network error.") }}', 'danger');
            } else {
                console.error('{{ __("Network error.") }}');
            }
            testSmsBtn.disabled = false;
            testSmsBtn.textContent = '{{ __("Send Test SMS") }}';
        });
    });
}

// Backup management
var csrfTokenBackup = document.querySelector('meta[name="csrf-token"]')?.content;

function renderBackupList(backups) {
    var el = document.getElementById('backup-list');
    if (!backups || backups.length === 0) {
        el.innerHTML = '<div class="p-4 text-center text-secondary">{{ __("No backups found. Click \"Create Backup Now\" to create your first backup.") }}</div>';
        return;
    }
    var html = '<div class="table-responsive"><table class="table table-vcenter mb-0"><thead><tr><th>{{ __("File") }}</th><th>{{ __("Size") }}</th><th>{{ __("Date") }}</th><th style="width:180px;">{{ __("Actions") }}</th></tr></thead><tbody>';
    backups.forEach(function(b) {
        html += '<tr><td><code>' + b.name + '</code></td><td>' + b.size + '</td><td>' + b.date + '</td><td>';
        html += '<a href="{{ url("settings/backups/download") }}/' + encodeURIComponent(b.name) + '" class="btn btn-sm btn-outline-primary me-1">{{ __("Download") }}</a>';
        html += '<button class="btn btn-sm btn-outline-danger" onclick="deleteBackup(\'' + b.name + '\')">{{ __("Delete") }}</button>';
        html += '</td></tr>';
    });
    html += '</tbody></table></div>';
    el.innerHTML = html;
}

function loadBackupList() {
    fetch('{{ route("settings.backupList") }}', {
        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfTokenBackup }
    })
    .then(function(r) { return r.json(); })
    .then(function(data) { renderBackupList(data.backups); })
    .catch(function() {
        document.getElementById('backup-list').innerHTML = '<div class="p-4 text-center text-danger">{{ __("Could not load backup list.") }}</div>';
    });
}

window.createBackup = function() {
    var btn = document.getElementById('backup-create-btn');
    var feedback = document.getElementById('backup-feedback');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> {{ __("Creating backup...") }}';
    feedback.style.display = 'none';

    fetch('{{ route("settings.backupCreate") }}', {
        method: 'POST',
        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfTokenBackup }
    })
    .then(function(r) { return r.json(); })
    .then(function(data) {
        btn.disabled = false;
        btn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M6 4h10l4 4v10a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2"/><path d="M12 14m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"/><path d="M14 4l0 4l-6 0l0 -4"/></svg> {{ __("Create Backup Now") }}';
        feedback.style.display = 'block';
        if (data.success) {
            feedback.className = 'mb-3 alert alert-success';
            feedback.textContent = data.message;
            renderBackupList(data.backups);
        } else {
            feedback.className = 'mb-3 alert alert-danger';
            feedback.textContent = data.message || '{{ __("Backup failed.") }}';
        }
    })
    .catch(function() {
        btn.disabled = false;
        btn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M6 4h10l4 4v10a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2"/><path d="M12 14m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"/><path d="M14 4l0 4l-6 0l0 -4"/></svg> {{ __("Create Backup Now") }}';
        feedback.style.display = 'block';
        feedback.className = 'mb-3 alert alert-danger';
        feedback.textContent = '{{ __("Network error. Please try again.") }}';
    });
};

window.deleteBackup = function(filename) {
    if (!confirm('{{ __("Delete this backup? This cannot be undone.") }}')) return;
