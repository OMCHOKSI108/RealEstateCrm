
// Save AI result as Activity Note
var saveNoteBtn = document.getElementById('ai-save-note-btn');
if (saveNoteBtn) {
    saveNoteBtn.addEventListener('click', function() {
        var btn = this;
        btn.disabled = true;
        btn.textContent = '{{ __('Saving...') }}';
        var formData = new FormData();
        formData.append('type', 'note');
        formData.append('subject', document.getElementById('ai-modal-title').textContent);
        formData.append('body', lastAiResult);
        fetch('{{ url("/leads/" . $lead->id . "/activities") }}', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
            body: formData
        }).then(function(r) { return r.json(); }).then(function(res) {
            btn.textContent = '{{ __('Saved!') }}';
            btn.classList.remove('btn-success');
            btn.classList.add('btn-outline-success');
            setTimeout(function() { location.reload(); }, 800);
        }).catch(function() {
            btn.textContent = '{{ __('Failed') }}';
            btn.disabled = false;
        });
    });
}

// Property AI buttons (offer strategy + description) — use existing modal
document.querySelectorAll('.ai-prop-btn').forEach(function(btn) {
    btn.addEventListener('click', function() {
        var action = this.dataset.action;
        var propId = this.dataset.propId;
        var titles = { 'offer-strategy': '{{ __('AI Offer Strategy') }}', 'property-description': '{{ __('AI Property Description') }}', 'comparable-sales': '{{ __('AI Comparable Sales Analysis') }}' };
        showAiModal(titles[action] || '{{ __('AI') }}');
        fetch('{{ url("/ai") }}/' + action, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
            body: JSON.stringify({ property_id: parseInt(propId) })
        }).then(r => r.json()).then(res => {
            if (res.error) { showAiError(res.error); return; }
            showAiResult(res.strategy || res.description || res.analysis || '', false);
        }).catch(function() { showAiError('{{ __('Request failed.') }}'); });
    });
});
// AI Suggest Tasks
var suggestTasksBtn = document.getElementById('ai-suggest-tasks-btn');
if (suggestTasksBtn) {
    suggestTasksBtn.addEventListener('click', function() {
        var container = document.getElementById('ai-task-suggestions');
        var loading = document.getElementById('ai-task-suggestions-loading');
        var list = document.getElementById('ai-task-suggestions-list');
        container.style.display = 'block';
        loading.style.display = 'block';
        list.innerHTML = '';
        suggestTasksBtn.disabled = true;

        fetch('{{ url("/ai/suggest-tasks") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
            body: JSON.stringify({ lead_id: leadId })
        }).then(function(r) { return r.json(); }).then(function(res) {
            loading.style.display = 'none';
            suggestTasksBtn.disabled = false;
            if (res.error) {
                list.innerHTML = '<div class="text-danger small py-1">' + res.error + '</div>';
                return;
            }
            if (!res.tasks || !res.tasks.length) {
                list.innerHTML = '<div class="text-secondary small py-1">{{ __('No suggestions generated.') }}</div>';
                return;
            }
            var priorityColors = { high: 'bg-red-lt', medium: 'bg-yellow-lt', low: 'bg-green-lt' };
            var html = '';
            res.tasks.forEach(function(task) {
                var dueDate = new Date();
                dueDate.setDate(dueDate.getDate() + task.days_from_now);
                var dueDateStr = dueDate.toISOString().split('T')[0];
                var dueDateLabel = dueDate.toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
                html += '<div class="d-flex align-items-start py-2 border-bottom">';
                html += '<div class="flex-fill">';
                html += '<div class="fw-medium" style="font-size:13px;">' + task.title + '</div>';
                html += '<div class="text-secondary" style="font-size:11px;">';
                html += '<span class="badge ' + (priorityColors[task.priority] || 'bg-secondary-lt') + ' me-1">' + task.priority + '</span>';
                html += '{{ __('Due') }} ' + dueDateLabel;
                if (task.reason) html += ' &middot; ' + task.reason;
                html += '</div></div>';
                html += '<button type="button" class="btn btn-sm btn-outline-primary ms-2 ai-add-task-btn" data-title="' + task.title.replace(/"/g, '&quot;') + '" data-due="' + dueDateStr + '" style="white-space:nowrap;">+ {{ __('Add') }}</button>';
                html += '</div>';
            });
            list.innerHTML = html;

            // Wire up add buttons
            list.querySelectorAll('.ai-add-task-btn').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    var addBtn = this;
                    addBtn.disabled = true;
                    addBtn.textContent = '{{ __('Adding...') }}';
                    var formData = new FormData();
                    formData.append('title', addBtn.dataset.title);
                    formData.append('due_date', addBtn.dataset.due);
                    formData.append('_token', csrfToken);

                    fetch('{{ url("/leads/" . $lead->id . "/tasks") }}', {
                        method: 'POST',
                        headers: { 'Accept': 'text/html' },
                        body: formData
                    }).then(function(r) {
                        if (r.ok || r.redirected) {
                            addBtn.textContent = '{{ __('Added') }}';
                            addBtn.classList.remove('btn-outline-primary');
                            addBtn.classList.add('btn-success');
                            // Reload to show new task in list
                            setTimeout(function() { location.reload(); }, 800);
                        } else {
