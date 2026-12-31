    fetch('{{ url("settings/backups") }}/' + encodeURIComponent(filename), {
        method: 'DELETE',
        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfTokenBackup }
    })
    .then(function(r) { return r.json(); })
    .then(function(data) {
        if (data.success) renderBackupList(data.backups);
    });
};

var backupTab = document.querySelector('a[href="#tab-backups"]');
if (backupTab) {
    var backupLoaded = false;
    backupTab.addEventListener('shown.bs.tab', function() {
        if (!backupLoaded) { backupLoaded = true; loadBackupList(); }
    });
}

// API Logs viewer
window.loadApiLogs = function() {
    var container = document.getElementById('api-logs-container');
    container.innerHTML = '<span class="text-secondary"><span class="spinner-border spinner-border-sm me-1"></span> {{ __("Loading...") }}</span>';
    fetch('{{ route("settings.apiLogs") }}', {
        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfTokenBackup }
    })
    .then(function(r) { return r.json(); })
    .then(function(data) {
        if (!data.logs || data.logs.length === 0) {
            container.innerHTML = '<p class="text-secondary">{{ __("No API requests logged yet.") }}</p>';
            return;
        }
        var html = '<div class="table-responsive" style="max-height:400px;overflow-y:auto;"><table class="table table-sm table-vcenter"><thead><tr><th>{{ __("Method") }}</th><th>{{ __("Path") }}</th><th>{{ __("Status") }}</th><th>{{ __("IP") }}</th><th>{{ __("Duration") }}</th><th>{{ __("When") }}</th></tr></thead><tbody>';
        data.logs.forEach(function(l) {
            var methodColors = { GET: 'bg-blue-lt', POST: 'bg-green-lt', PUT: 'bg-orange-lt', DELETE: 'bg-red-lt' };
            var statusBg = l.status >= 400 ? 'bg-red-lt' : (l.status >= 300 ? 'bg-yellow-lt' : 'bg-green-lt');
            html += '<tr>';
            html += '<td><span class="badge ' + (methodColors[l.method] || 'bg-secondary-lt') + '">' + l.method + '</span></td>';
            html += '<td><code class="small">' + l.path + '</code></td>';
            html += '<td><span class="badge ' + statusBg + '">' + l.status + '</span></td>';
            html += '<td class="text-secondary small">' + l.ip + '</td>';
            html += '<td class="text-secondary small">' + l.duration + '</td>';
            html += '<td class="text-secondary small">' + l.date + '</td>';
            html += '</tr>';
        });
        html += '</tbody></table></div>';
        container.innerHTML = html;
    })
    .catch(function() {
        container.innerHTML = '<p class="text-danger">{{ __("Failed to load API logs.") }}</p>';
    });
};

// AI test connection
var testBtn = document.getElementById('ai-test-btn');
if (testBtn) {
    testBtn.addEventListener('click', function() {
        var resultEl = document.getElementById('ai-test-result');
        testBtn.disabled = true;
        testBtn.textContent = '{{ __('Testing...') }}';
        resultEl.style.display = 'block';
        resultEl.innerHTML = '<span class="text-secondary">{{ __('Connecting to AI provider...') }}</span>';

        fetch('{{ route("ai.testConnection") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
            }
        }).then(function(r) { return r.json(); }).then(function(data) {
            if (data.success) {
                resultEl.innerHTML = '<span class="badge bg-green-lt">{{ __('Connected successfully!') }}</span>';
            } else {
                resultEl.innerHTML = '<span class="badge bg-red-lt">' + (data.message || data.error || '{{ __('Connection failed.') }}') + '</span>';
            }
            testBtn.disabled = false;
            testBtn.textContent = '{{ __('Test Connection') }}';
        }).catch(function() {
            resultEl.innerHTML = '<span class="badge bg-red-lt">{{ __('Network error.') }}</span>';
            testBtn.disabled = false;
            testBtn.textContent = '{{ __('Test Connection') }}';
        });
    });
}
