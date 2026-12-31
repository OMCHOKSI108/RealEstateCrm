            if (res.success) {
                window.location.reload();
            } else {
                var msg = res.message || res.errors ? Object.values(res.errors || {}).flat().join(', ') : '{{ __("Failed to save step.") }}';
                alert(msg);
            }
        }).catch(function(e) {
            alert('{{ __("Request failed. Please try again.") }}');
        }).finally(function() {
            btn.disabled = false;
            btn.textContent = editId ? '{{ __("Update Step") }}' : '{{ __("Add Step") }}';
        });
    });

    // === Edit Step ===
    document.querySelectorAll('.edit-step-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var step = JSON.parse(this.dataset.step);
            document.getElementById('edit-step-id').value = step.id;
            document.getElementById('step-modal-title').textContent = '{{ __("Edit Step") }}';
            document.getElementById('save-step-btn').textContent = '{{ __("Update Step") }}';

            // Set step type
            var typeRadio = document.getElementById('type-' + step.type);
            if (typeRadio) { typeRadio.checked = true; typeRadio.dispatchEvent(new Event('change')); }

            if (step.type === 'action') {
                actionSelect.value = step.action_type || 'send_email';
                actionSelect.dispatchEvent(new Event('change'));
                // Fill config fields
                var config = step.config || {};
                var group = document.querySelector('.action-field-group[data-action="' + step.action_type + '"]');
                if (group) {
                    group.querySelectorAll('[data-config]').forEach(function(el) {
                        el.value = config[el.dataset.config] || '';
                    });
                }
            } else if (step.type === 'condition') {
                document.getElementById('condition-field').value = step.condition_field || '';
                document.getElementById('condition-operator').value = step.condition_operator || 'equals';
                document.getElementById('condition-value').value = step.condition_value || '';
                var nextEl = document.getElementById('condition-next-step');
                var altEl = document.getElementById('condition-alt-step');
                if (nextEl) nextEl.value = step.next_step_id || '';
                if (altEl) altEl.value = step.alt_step_id || '';
            } else if (step.type === 'delay') {
                var mins = step.delay_minutes || 60;
                if (mins >= 1440 && mins % 1440 === 0) {
                    document.getElementById('delay-amount').value = mins / 1440;
                    document.getElementById('delay-unit').value = 'days';
                } else if (mins >= 60 && mins % 60 === 0) {
                    document.getElementById('delay-amount').value = mins / 60;
                    document.getElementById('delay-unit').value = 'hours';
                } else {
                    document.getElementById('delay-amount').value = mins;
                    document.getElementById('delay-unit').value = 'minutes';
                }
                updateDelayPreview();
            }

            var modal = new bootstrap.Modal(document.getElementById('add-step-modal'));
            modal.show();
        });
    });

    // Reset modal when opening for "Add"
    document.querySelector('[data-bs-target="#add-step-modal"]') && document.querySelectorAll('[data-bs-target="#add-step-modal"]').forEach(function(btn) {
        btn.addEventListener('click', function() {
            document.getElementById('edit-step-id').value = '';
            document.getElementById('step-modal-title').textContent = '{{ __("Add Step") }}';
            document.getElementById('save-step-btn').textContent = '{{ __("Add Step") }}';
            // Reset form fields
            document.getElementById('type-action').checked = true;
            document.getElementById('type-action').dispatchEvent(new Event('change'));
            actionSelect.value = 'send_email';
            actionSelect.dispatchEvent(new Event('change'));
            document.querySelectorAll('#add-step-modal input[type="text"], #add-step-modal textarea').forEach(function(el) { el.value = ''; });
            document.getElementById('delay-amount').value = 1;
            document.getElementById('delay-unit').value = 'hours';
            updateDelayPreview();
        });
    });

    // === Delete Step ===
    document.querySelectorAll('.delete-step-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            if (!confirm('{{ __("Delete this step?") }}')) return;
            var stepId = this.dataset.stepId;
            fetch(baseUrl + '/steps/' + stepId, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json', 'Content-Type': 'application/json' }
            }).then(function(r) { return r.json(); }).then(function(res) {
                if (res.success) window.location.reload();
            });
        });
    });

    // === Drag & Drop Reorder ===
    var stepList = document.getElementById('step-list');
    var dragItem = null;

    stepList.addEventListener('dragstart', function(e) {
        var card = e.target.closest('.wf-step-card');
        if (!card) return;
        dragItem = card;
        card.classList.add('dragging');
        e.dataTransfer.effectAllowed = 'move';
        e.dataTransfer.setData('text/plain', card.dataset.stepId);
    });

    stepList.addEventListener('dragend', function(e) {
        var card = e.target.closest('.wf-step-card');
        if (card) card.classList.remove('dragging');
        document.querySelectorAll('.wf-step-card').forEach(function(c) { c.classList.remove('drag-over'); });
        dragItem = null;
