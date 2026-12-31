            if (!file.name.endsWith('.json')) {
                showFeedback(langUploadFeedback, '{{ __('File must have a .json extension.') }}', true);
                return;
            }

            // Read and validate JSON before uploading
            var reader = new FileReader();
            reader.onload = function(e) {
                try {
                    JSON.parse(e.target.result);
                } catch (err) {
                    showFeedback(langUploadFeedback, '{{ __('File contains invalid JSON.') }}', true);
                    return;
                }

                var formData = new FormData();
                formData.append('language_file', file);

                langUploadBtn.disabled = true;
                langUploadBtn.textContent = '{{ __('Uploading...') }}';

                fetch('{{ route("settings.uploadLanguageFile") }}', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: formData
                })
                .then(function(r) { return r.json(); })
                .then(function(data) {
                    langUploadBtn.disabled = false;
                    langUploadBtn.textContent = '{{ __('Upload Language File') }}';
                    langUploadInput.value = '';

                    if (data.success) {
                        showFeedback(langUploadFeedback, data.message || '{{ __('File uploaded successfully.') }}', false);
                        loadLanguageList();
                    } else {
                        showFeedback(langUploadFeedback, data.error || '{{ __('Upload failed.') }}', true);
                    }
                })
                .catch(function() {
                    langUploadBtn.disabled = false;
                    langUploadBtn.textContent = '{{ __('Upload Language File') }}';
                    showFeedback(langUploadFeedback, '{{ __('Network error.') }}', true);
                });
            };
            reader.readAsText(file);
        });
    }

    // Load language list when the tab is shown
    var langTab = document.querySelector('a[href="#tab-languages"]');
    if (langTab) {
        langTab.addEventListener('shown.bs.tab', function() {
            if (!langTabLoaded) {
                langTabLoaded = true;
                loadLanguageList();
            }
        });
    }
})();

// ── Webhook "All Events" toggle ──────────────────────
var allEventsCheckbox = document.getElementById('webhook-all-events');
if (allEventsCheckbox) {
    allEventsCheckbox.addEventListener('change', function() {
        var checkboxes = document.querySelectorAll('.webhook-event-checkbox');
        checkboxes.forEach(function(cb) {
            cb.disabled = allEventsCheckbox.checked;
            if (allEventsCheckbox.checked) cb.checked = false;
        });
    });
}

// Storage driver toggle
var storageDiskSelect = document.getElementById('storage-disk-select');
if (storageDiskSelect) {
    storageDiskSelect.addEventListener('change', function() {
        var isS3 = this.value === 's3';
        var s3Fields = document.getElementById('s3-config-fields');
        var testBtn = document.getElementById('test-s3-btn');
        if (s3Fields) s3Fields.style.display = isS3 ? '' : 'none';
        if (testBtn) testBtn.style.display = isS3 ? '' : 'none';
    });
}

// S3 connection test
function testS3Connection() {
    var btn = document.getElementById('test-s3-btn');
    var result = document.getElementById('s3-test-result');
    var form = btn.closest('form');

    btn.disabled = true;
    btn.textContent = '{{ __("Testing...") }}';
    result.innerHTML = '<span class="text-muted">{{ __("Connecting...") }}</span>';

    var formData = new FormData(form);
    var data = {};
    formData.forEach(function(v, k) { if (k.startsWith('s3_')) data[k] = v; });

    fetch('{{ route("settings.testS3") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json',
        },
        body: JSON.stringify(data)
    }).then(function(r) { return r.json(); }).then(function(data) {
        if (data.success) {
            result.innerHTML = '<span class="badge bg-green-lt">' + data.message + '</span>';
        } else {
            result.innerHTML = '<span class="badge bg-red-lt">' + (data.message || '{{ __("Connection failed.") }}') + '</span>';
