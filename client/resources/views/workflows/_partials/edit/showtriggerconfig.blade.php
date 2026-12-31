
(function() {
    var CSRF = document.querySelector('meta[name="csrf-token"]').content;
    var workflowId = {{ $workflow->id }};
    var baseUrl = '{{ url("/workflows") }}';

    // === Trigger Config Toggle ===
    var triggerSelect = document.getElementById('trigger-type');
    function showTriggerConfig() {
        document.querySelectorAll('.trigger-config').forEach(function(el) { el.style.display = 'none'; });
        var val = triggerSelect.value;
        if (val === 'lead.status_changed') document.getElementById('config-status').style.display = 'block';
        else if (val === 'deal.stage_changed') document.getElementById('config-stage').style.display = 'block';
        else if (val === 'lead.score_above') document.getElementById('config-threshold').style.display = 'block';
    }
    triggerSelect.addEventListener('change', showTriggerConfig);
    showTriggerConfig();

    // === Active Toggle ===
    document.getElementById('workflow-active-toggle').addEventListener('change', function() {
        var label = document.getElementById('workflow-status-label');
        var toggle = this;
        fetch(baseUrl + '/' + workflowId + '/toggle', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json', 'Content-Type': 'application/json' }
        }).then(function(r) { return r.json(); }).then(function(res) {
            if (res.success) {
                label.textContent = res.is_active ? '{{ __("Active") }}' : '{{ __("Inactive") }}';
            } else {
                toggle.checked = !toggle.checked;
            }
        }).catch(function() { toggle.checked = !toggle.checked; });
    });

    // === Step Type Toggle in Modal ===
    document.querySelectorAll('input[name="step_type"]').forEach(function(radio) {
        radio.addEventListener('change', function() {
            document.querySelectorAll('.step-type-config').forEach(function(el) { el.style.display = 'none'; });
            if (this.value === 'action') document.getElementById('action-config').style.display = 'block';
            else if (this.value === 'condition') document.getElementById('condition-config').style.display = 'block';
            else if (this.value === 'delay') document.getElementById('delay-config').style.display = 'block';
        });
    });

    // === Action Type Toggle ===
    var actionSelect = document.getElementById('action-type-select');
    actionSelect.addEventListener('change', function() {
        document.querySelectorAll('.action-field-group').forEach(function(el) { el.style.display = 'none'; });
        var group = document.querySelector('.action-field-group[data-action="' + this.value + '"]');
        if (group) group.style.display = 'block';
    });
    // Show first action group by default
    document.querySelector('.action-field-group[data-action="send_email"]').style.display = 'block';

    // === Delay Preview ===
    function updateDelayPreview() {
        var amount = parseInt(document.getElementById('delay-amount').value) || 1;
        var unit = document.getElementById('delay-unit').value;
        var minutes = amount;
        if (unit === 'hours') minutes = amount * 60;
        else if (unit === 'days') minutes = amount * 1440;
        document.getElementById('delay-preview').textContent = '= ' + minutes + ' {{ __("minutes") }}';
    }
    document.getElementById('delay-amount').addEventListener('input', updateDelayPreview);
    document.getElementById('delay-unit').addEventListener('change', updateDelayPreview);
    updateDelayPreview();

    // === Save Step ===
    document.getElementById('save-step-btn').addEventListener('click', function() {
        var btn = this;
        var editId = document.getElementById('edit-step-id').value;
        var stepType = document.querySelector('input[name="step_type"]:checked').value;
        var payload = { type: stepType };

        if (stepType === 'action') {
            payload.action_type = actionSelect.value;
            var config = {};
            var group = document.querySelector('.action-field-group[data-action="' + actionSelect.value + '"]');
            if (group) {
                group.querySelectorAll('[data-config]').forEach(function(el) {
                    var key = el.dataset.config;
                    var val = el.value.trim();
                    if (val) config[key] = val;
                });
            }
            payload.config = config;
        } else if (stepType === 'condition') {
            payload.condition_field = document.getElementById('condition-field').value;
            payload.condition_operator = document.getElementById('condition-operator').value;
            payload.condition_value = document.getElementById('condition-value').value;
            var nextEl = document.getElementById('condition-next-step');
            var altEl = document.getElementById('condition-alt-step');
            if (nextEl && nextEl.value) payload.next_step_id = parseInt(nextEl.value);
            if (altEl && altEl.value) payload.alt_step_id = parseInt(altEl.value);
        } else if (stepType === 'delay') {
            var amount = parseInt(document.getElementById('delay-amount').value) || 1;
            var unit = document.getElementById('delay-unit').value;
            if (unit === 'hours') payload.delay_minutes = amount * 60;
            else if (unit === 'days') payload.delay_minutes = amount * 1440;
            else payload.delay_minutes = amount;
        }

        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> {{ __("Saving...") }}';

        var url = editId
            ? baseUrl + '/steps/' + editId
            : baseUrl + '/' + workflowId + '/steps';
        var method = editId ? 'PUT' : 'POST';

        fetch(url, {
            method: method,
            headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json', 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        }).then(function(r) { return r.json(); }).then(function(res) {
