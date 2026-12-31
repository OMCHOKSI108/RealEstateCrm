
document.addEventListener('DOMContentLoaded', function() {
    var systemActionOverlay = document.getElementById('system-action-overlay');
    var systemActionOverlayTitle = document.getElementById('system-action-overlay-title');
    var systemActionOverlayMessage = document.getElementById('system-action-overlay-message');
    var systemActionOverlayDetails = document.getElementById('system-action-overlay-details');
    var busyStateActive = false;

    function setSystemActionOverlayDetails(details) {
        if (!systemActionOverlayDetails) {
            return;
        }

        var detailItems = Array.isArray(details)
            ? details.filter(Boolean)
            : (details || '').split('|').map(function (item) { return item.trim(); }).filter(Boolean);

        if (detailItems.length > 0) {
            systemActionOverlayDetails.innerHTML = '<ul class="mb-0 ps-3"><li>' + detailItems.join('</li><li>') + '</li></ul>';
            systemActionOverlayDetails.classList.remove('d-none');
        } else {
            systemActionOverlayDetails.innerHTML = '';
            systemActionOverlayDetails.classList.add('d-none');
        }
    }

    function activateSystemActionOverlay(title, message, details) {
        if (!systemActionOverlay || busyStateActive) {
            return;
        }

        busyStateActive = true;
        if (systemActionOverlayTitle) {
            systemActionOverlayTitle.textContent = title || '{{ __('Please Wait') }}';
        }
        systemActionOverlayMessage.textContent = message || '{{ __('A system action is currently running. Please keep this page open until it finishes.') }}';
        setSystemActionOverlayDetails(details);
        systemActionOverlay.classList.remove('d-none');
        document.body.classList.add('overflow-hidden');
    }

    function setBusyControlsDisabled(form, disabled) {
        form.querySelectorAll('button, input[type="submit"]').forEach(function (control) {
            control.disabled = disabled;
        });
    }

    function applySnapshotProgressState(data) {
        if (systemActionOverlayTitle) {
            systemActionOverlayTitle.textContent = data.status === 'failed'
                ? '{{ __('Snapshot Failed') }}'
                : (data.status === 'ready' ? '{{ __('Snapshot Ready') }}' : '{{ __('Creating Snapshot') }}');
        }

        systemActionOverlayMessage.textContent = data.summary || '{{ __('A system action is currently running. Please keep this page open until it finishes.') }}';
        setSystemActionOverlayDetails(data.details || []);
    }

    var snapshotStatusPoller = null;

    function stopSnapshotStatusPolling() {
        if (snapshotStatusPoller) {
            clearInterval(snapshotStatusPoller);
            snapshotStatusPoller = null;
        }
    }

    function handleSnapshotState(data) {
        applySnapshotProgressState(data);

        if (data.is_terminal) {
            stopSnapshotStatusPolling();
            window.location = data.redirect_url || '{{ route('settings.index', ['tab' => 'system']) }}';
            return true;
        }

        return false;
    }

    function startSnapshotStatusPolling(statusUrl) {
        stopSnapshotStatusPolling();

        if (!statusUrl) {
            return;
        }

        snapshotStatusPoller = setInterval(function () {
            fetch(statusUrl, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(function (response) {
                if (!response.ok) {
                    throw new Error('{{ __('Unable to fetch snapshot status.') }}');
                }

                return response.json();
            })
            .then(function (data) {
                handleSnapshotState(data);
            })
            .catch(function () {
                stopSnapshotStatusPolling();
            });
        }, 3000);
    }

    function startAsyncSnapshotCreate(form) {
        var formData = new URLSearchParams(new FormData(form));
        var redirectUrl = '{{ route('settings.index', ['tab' => 'system']) }}';
        var statusUrl = null;

