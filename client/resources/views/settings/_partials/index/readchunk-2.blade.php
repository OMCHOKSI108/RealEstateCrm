            if (!response.ok || !response.body) {
                throw new Error('{{ __('Unable to start snapshot restore.') }}');
            }

            var reader = response.body.getReader();
            var decoder = new TextDecoder();
            var buffer = '';

            function readChunk() {
                return reader.read().then(function (result) {
                    if (result.done) {
                        window.location = redirectUrl;
                        return;
                    }

                    buffer += decoder.decode(result.value, { stream: true });
                    var lines = buffer.split('\n');
                    buffer = lines.pop();

                    lines.forEach(function (line) {
                        if (!line.trim()) {
                            return;
                        }

                        var data = JSON.parse(line);
                        redirectUrl = data.redirect_url || redirectUrl;

                        if (systemActionOverlayTitle) {
                            systemActionOverlayTitle.textContent = data.success === false
                                ? '{{ __('Restore Failed') }}'
                                : (data.step === 'done' ? '{{ __('Restore Complete') }}' : '{{ __('Restoring Snapshot') }}');
                        }

                        systemActionOverlayMessage.textContent = data.message || restoreStepLabels[data.step] || '{{ __('Processing restore step.') }}';
                        setSystemActionOverlayDetails(data.step === 'failed' ? [] : buildRestoreStepDetails(data.step));

                        if (data.is_terminal) {
                            setTimeout(function () {
                                window.location = redirectUrl;
                            }, data.success === false ? 3000 : 1000);
                        }
                    });

                    return readChunk();
                });
            }

            return readChunk();
        })
        .catch(function (error) {
            if (systemActionOverlayTitle) {
                systemActionOverlayTitle.textContent = '{{ __('Restore Failed') }}';
            }
            systemActionOverlayMessage.textContent = error.message || '{{ __('Unable to start snapshot restore.') }}';
            setSystemActionOverlayDetails([]);
            busyStateActive = false;
            setBusyControlsDisabled(form, false);
        });
    }

    document.querySelectorAll('form[data-busy-submit]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (busyStateActive) {
                event.preventDefault();
                return false;
            }

            setBusyControlsDisabled(form, true);
            activateSystemActionOverlay(form.getAttribute('data-busy-title'), form.getAttribute('data-busy-message'), form.getAttribute('data-busy-details'));

            if (form.getAttribute('data-async-progress') === 'snapshot-create') {
                event.preventDefault();
                startAsyncSnapshotCreate(form);
            } else if (form.getAttribute('data-async-progress') === 'snapshot-restore') {
                event.preventDefault();
                startAsyncSnapshotRestore(form);
            }
        });
    });
    function loadSystemHealth() {
        fetch('{{ route("settings.health") }}', {
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
        })
        .then(function(r) { return r.json(); })
        .then(function(data) {
            document.getElementById('sys-app-version').textContent = data.app_version || '-';
            document.getElementById('sys-php').textContent = data.php_version;
            document.getElementById('sys-laravel').textContent = data.laravel_version;
            document.getElementById('sys-db').innerHTML = data.db_connection === 'OK'
                ? '<span class="badge bg-green-lt">{{ __('OK') }}</span>'
                : '<span class="badge bg-red-lt">' + data.db_connection + '</span>';
            document.getElementById('sys-storage').innerHTML = data.storage_writable
                ? '<span class="badge bg-green-lt">{{ __('Writable') }}</span>'
                : '<span class="badge bg-red-lt">{{ __('Not Writable') }}</span>';
            document.getElementById('sys-queue').textContent = data.queue_driver;

            var updatesEl = document.getElementById('sys-updates');
            updatesEl.innerHTML = '<div class="fw-bold">{{ __('Current Version') }}: <span class="badge bg-blue-lt">' + (data.app_version || '-') + '</span></div>';

            var pluginsEl = document.getElementById('sys-plugins');
            if (data.plugins && data.plugins.length > 0) {
                var html = '<div class="table-responsive"><table class="table table-vcenter"><thead><tr><th>{{ __('Plugin') }}</th><th>{{ __('Version') }}</th><th>{{ __('Author') }}</th></tr></thead><tbody>';
                data.plugins.forEach(function(p) {
                    html += '<tr><td>' + p.name + '</td><td><span class="badge bg-blue-lt">' + p.version + '</span></td><td>' + p.author + '</td></tr>';
                });
                html += '</tbody></table></div>';
                pluginsEl.innerHTML = html;
            } else {
                pluginsEl.innerHTML = '<span class="text-secondary">{{ __('No active plugins.') }}</span>';
            }
        })
        .catch(function() {
            document.getElementById('sys-app-version').textContent = '{{ __('Error loading health data') }}';
            document.getElementById('sys-php').textContent = '{{ __('Error loading health data') }}';
        });
