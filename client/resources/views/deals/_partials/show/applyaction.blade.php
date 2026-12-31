            var row = document.createElement('div');
            row.className = 'd-flex align-items-center justify-content-between border rounded p-2 mb-2';
            var left = document.createElement('div');
            left.className = 'd-flex align-items-center gap-2';

            var icon = '';
            var detail = '';
            if (action.type === 'stage_change') {
                icon = '<span class="badge bg-blue-lt">{{ __('Stage') }}</span>';
                detail = '<span>' + action.label + ' &rarr; <strong>' + (stageLabels[action.stage] || action.stage) + '</strong></span>';
            } else if (action.type === 'create_task') {
                icon = '<span class="badge bg-yellow-lt">{{ __('Task') }}</span>';
                var pColor = priorityColors[action.priority] || 'secondary';
                detail = '<span>' + action.label + ' <span class="badge bg-' + pColor + '-lt ms-1">' + (priorityLabels[action.priority] || action.priority) + '</span> <span class="text-secondary small">(' + action.due_days + 'd)</span></span>';
            } else if (action.type === 'add_note') {
                icon = '<span class="badge bg-cyan-lt">{{ __('Note') }}</span>';
                detail = '<span>' + action.label + '</span>';
            }
            left.innerHTML = icon + detail;

            var btn = document.createElement('button');
            btn.className = 'btn btn-sm btn-outline-success ms-2';
            btn.style.whiteSpace = 'nowrap';
            btn.textContent = '{{ __('Apply') }}';
            btn.setAttribute('data-action-idx', idx);
            btn.addEventListener('click', function() { applyAction(action, this); });

            row.appendChild(left);
            row.appendChild(btn);
            container.appendChild(row);
        });
    }

    function applyAction(action, btn) {
        btn.disabled = true;
        btn.textContent = '{{ __('Applying...') }}';

        if (action.type === 'stage_change') {
            fetch('{{ url("/pipeline") }}/{{ $deal->id }}/stage', {
                method: 'PATCH',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
                body: JSON.stringify({ stage: action.stage })
            }).then(function(r) { return r.json(); }).then(function(data) {
                if (data.success) { markApplied(btn); setTimeout(function() { location.reload(); }, 800); }
                else { markFailed(btn); }
            }).catch(function() { markFailed(btn); });

        } else if (action.type === 'create_task') {
            var dueDate = new Date();
            dueDate.setDate(dueDate.getDate() + (action.due_days || 3));
            var dueDateStr = dueDate.toISOString().split('T')[0];
            fetch('{{ url("/leads/" . $deal->lead_id . "/tasks") }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
                body: JSON.stringify({ title: action.title || action.label, due_date: dueDateStr })
            }).then(function(r) {
                if (r.redirected || !r.ok) throw new Error('HTTP ' + r.status);
                return r.json();
            }).then(function(data) {
                if (data.success) { markApplied(btn, '{{ __('Task Created') }}'); }
                else { console.error('Task create response:', data); markFailed(btn); }
            }).catch(function(e) { console.error('Task create error:', e); markFailed(btn); });

        } else if (action.type === 'add_note') {
            fetch('{{ url("/pipeline/" . $deal->id . "/activities") }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
                body: JSON.stringify({ type: 'note', subject: '{{ __('AI Recommendation') }}', body: action.text || action.label })
            }).then(function(r) {
                if (r.redirected || !r.ok) throw new Error('HTTP ' + r.status);
                return r.json();
            }).then(function(data) {
                if (data.success || data.id) { markApplied(btn, '{{ __('Note Saved') }}'); }
                else { console.error('Note save response:', data); markFailed(btn); }
            }).catch(function(e) { console.error('Note save error:', e); markFailed(btn); });
        }
    }

    function markApplied(btn, label) {
        btn.textContent = label || '{{ __('Applied') }}';
        btn.className = 'btn btn-sm btn-success ms-2 disabled';
        btn.disabled = true;
    }
    function markFailed(btn) {
        btn.textContent = '{{ __('Failed') }}';
        btn.className = 'btn btn-sm btn-outline-danger ms-2';
        setTimeout(function() { btn.textContent = '{{ __('Apply') }}'; btn.className = 'btn btn-sm btn-outline-success ms-2'; btn.disabled = false; }, 2000);
    }

    function showDealAiError(msg) {
        document.getElementById('deal-ai-loading').style.display = 'none';
        document.getElementById('deal-ai-error').style.display = 'block';
        document.getElementById('deal-ai-error').textContent = msg;
    }

    function dealAiRequest(url, data, title) {
        showDealAiModal(title);
        fetch(url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
            body: JSON.stringify(data)
        }).then(function(r) { return r.json(); }).then(function(res) {
            if (res.error) {
                showDealAiError(res.error);
                return;
            }
            var text = res.analysis || res.advice || res.message || '';
            showDealAiResult(text, res.actions || []);
        }).catch(function() {
            showDealAiError('{{ __('Request failed. Please try again.') }}');
        });
    }

    // AI Analysis button
    document.getElementById('ai-analyze-btn').addEventListener('click', function() {
