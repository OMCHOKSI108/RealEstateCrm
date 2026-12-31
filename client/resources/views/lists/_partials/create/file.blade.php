<script>
document.querySelector('input[name="file"]').addEventListener('change', function(e) {
    var file = e.target.files[0];
    if (!file || !file.name.endsWith('.csv')) return;

    var preview = document.getElementById('csv-mapping-preview');
    var loading = document.getElementById('csv-mapping-loading');
    var tableEl = document.getElementById('csv-mapping-table');
    var errorEl = document.getElementById('csv-mapping-error');
    var statusEl = document.getElementById('csv-mapping-status');

    preview.style.display = 'block';
    loading.style.display = 'block';
    tableEl.style.display = 'none';
    errorEl.style.display = 'none';
    statusEl.textContent = '{{ __('Analyzing...') }}';
    statusEl.className = 'badge bg-blue-lt';

    var reader = new FileReader();
    reader.onload = function(evt) {
        var lines = evt.target.result.split('\n').filter(function(l) { return l.trim(); });
        if (lines.length < 2) {
            loading.style.display = 'none';
            errorEl.style.display = 'block';
            errorEl.textContent = '{{ __('CSV must have at least a header row and one data row.') }}';
            statusEl.textContent = '{{ __('Error') }}';
            statusEl.className = 'badge bg-red-lt';
            return;
        }

        var headers = lines[0].split(',').map(function(h) { return h.trim().replace(/^"|"$/g, ''); });
        var sampleRows = [];
        for (var i = 1; i < Math.min(4, lines.length); i++) {
            sampleRows.push(lines[i].split(',').map(function(v) { return v.trim().replace(/^"|"$/g, ''); }));
        }

        fetch('{{ url("/ai/suggest-csv-mapping") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ headers: headers, sample_rows: sampleRows })
        }).then(function(r) { return r.json(); }).then(function(res) {
            loading.style.display = 'none';
            if (res.error) {
                errorEl.style.display = 'block';
                errorEl.textContent = res.error;
                statusEl.textContent = '{{ __('Error') }}';
                statusEl.className = 'badge bg-red-lt';
                return;
            }

            var mapping = res.mapping || {};
            var crmFields = {
                'first_name': '{{ __('First Name') }}', 'last_name': '{{ __('Last Name') }}', 'phone': '{{ __('Phone') }}',
                'email': '{{ __('Email') }}', 'address': '{{ __('Address') }}', 'city': '{{ __('City') }}', 'state': '{{ __('State') }}',
                'zip_code': '{{ __('Zip Code') }}', 'lead_source': '{{ __('Lead Source') }}', '': '{{ __('(Skip)') }}'
            };

            var html = '<table class="table table-vcenter table-sm mb-0">';
            html += '<thead><tr><th>{{ __('CSV Column') }}</th><th>{{ __('Sample Data') }}</th><th>{{ __('Maps To') }}</th></tr></thead><tbody>';
            headers.forEach(function(header, idx) {
                var sample = sampleRows[0] && sampleRows[0][idx] ? sampleRows[0][idx] : '-';
                var mapped = mapping[idx] || mapping[String(idx)] || '';
                var mappedLabel = crmFields[mapped] || mapped || '{{ __('(Skip)') }}';
                var badgeClass = mapped ? 'bg-green-lt' : 'bg-secondary-lt';
                html += '<tr><td><code>' + escHtml(header) + '</code></td><td class="text-secondary">' + escHtml(sample) + '</td><td><span class="badge ' + badgeClass + '">' + escHtml(mappedLabel) + '</span></td></tr>';
            });
            html += '</tbody></table>';

            tableEl.innerHTML = html;
            tableEl.style.display = 'block';
            statusEl.textContent = '{{ __('Ready') }}';
            statusEl.className = 'badge bg-green-lt';
        }).catch(function() {
            loading.style.display = 'none';
            errorEl.style.display = 'block';
            errorEl.textContent = '{{ __('AI mapping request failed.') }}';
            statusEl.textContent = '{{ __('Error') }}';
            statusEl.className = 'badge bg-red-lt';
        });
    };
    reader.readAsText(file);
});
</script>