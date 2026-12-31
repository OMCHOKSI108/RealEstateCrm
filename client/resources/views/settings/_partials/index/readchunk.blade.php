        stopSnapshotStatusPolling();

        fetch(form.action, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'
            },
            body: formData.toString()
        })
        .then(function (response) {
            if (!response.ok || !response.body) {
                throw new Error('{{ __('Unable to start snapshot creation.') }}');
            }

            var reader = response.body.getReader();
            var decoder = new TextDecoder();
            var buffer = '';

            function readChunk() {
                return reader.read().then(function (result) {
                    if (result.done) {
                        if (statusUrl) {
                            startSnapshotStatusPolling(statusUrl);
                            return;
                        }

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
                        statusUrl = data.status_url || statusUrl;

                        if (statusUrl && !snapshotStatusPoller && !data.is_terminal) {
                            startSnapshotStatusPolling(statusUrl);
                        }

                        handleSnapshotState(data);
                    });

                    return readChunk();
                });
            }

            return readChunk();
        })
        .catch(function (error) {
            stopSnapshotStatusPolling();
            if (systemActionOverlayTitle) {
                systemActionOverlayTitle.textContent = '{{ __('Snapshot Failed') }}';
            }
            systemActionOverlayMessage.textContent = error.message || '{{ __('Unable to start snapshot creation.') }}';
            setSystemActionOverlayDetails([]);
            busyStateActive = false;
            setBusyControlsDisabled(form, false);
        });
    }
    var restoreStepLabels = {
        start: '{{ __("Preparing to restore the selected recovery snapshot.") }}',
        validate: '{{ __("Validating the snapshot archive and checking file permissions.") }}',
        backup: '{{ __("Creating a protective database backup before restoring.") }}',
        maintenance: '{{ __("Putting the CRM into maintenance mode.") }}',
        database: '{{ __("Restoring the database backup captured with this snapshot.") }}',
        files: '{{ __("Copying snapshot files back into the install directory.") }}',
        post_restore: '{{ __("Running post-restore maintenance (caches, migrations).") }}',
        done: '{{ __("Manual recovery snapshot restored successfully.") }}',
        rollback: '{{ __("Restore failed. Rolling back to the pre-restore database state.") }}'
    };

    var restoreStepOrder = ['validate', 'backup', 'maintenance', 'database', 'files', 'post_restore', 'done'];

    function buildRestoreStepDetails(currentStep) {
        return restoreStepOrder.map(function (step) {
            var label = restoreStepLabels[step] || step;
            var idx = restoreStepOrder.indexOf(currentStep);
            var stepIdx = restoreStepOrder.indexOf(step);

            if (stepIdx < idx) {
                return '\u2705 ' + label;
            } else if (stepIdx === idx) {
                return '\u25b6 ' + label;
            } else {
                return '\u2003 ' + label;
            }
        });
    }

    function startAsyncSnapshotRestore(form) {
        var formData = new URLSearchParams(new FormData(form));
        var redirectUrl = '{{ route('settings.index', ['tab' => 'system']) }}';

        fetch(form.action, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'
            },
            body: formData.toString()
        })
        .then(function (response) {
