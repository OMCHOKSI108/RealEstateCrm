}

function applyPipelineAction(action, btn) {
    var csrfTkn = document.querySelector('meta[name="csrf-token"]').content;
    btn.disabled = true;
    btn.textContent = '{{ __('Applying...') }}';

    if (action.type === 'stage_change' && _pipelineCurrentDealId) {
        fetch('{{ url("/pipeline") }}/' + _pipelineCurrentDealId + '/stage', {
            method: 'PATCH',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfTkn, 'Accept': 'application/json' },
            body: JSON.stringify({ stage: action.stage })
        }).then(r => r.json()).then(data => {
            if (data.success) { markPApplied(btn); setTimeout(() => location.reload(), 800); }
            else { markPFailed(btn); }
        }).catch(() => markPFailed(btn));

    } else if (action.type === 'create_task' && _pipelineCurrentLeadId) {
        var due = new Date(); due.setDate(due.getDate() + (action.due_days || 3));
        fetch('{{ url("/leads") }}/' + _pipelineCurrentLeadId + '/tasks', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfTkn, 'Accept': 'application/json' },
            body: JSON.stringify({ title: action.title || action.label, due_date: due.toISOString().split('T')[0] })
        }).then(r => {
            if (r.redirected || !r.ok) throw new Error('HTTP ' + r.status);
            return r.json();
        }).then(data => {
            if (data.success) { markPApplied(btn, '{{ __('Task Created') }}'); }
            else { console.error('Task create response:', data); markPFailed(btn); }
        }).catch(e => { console.error('Task create error:', e); markPFailed(btn); });

    } else if (action.type === 'add_note' && _pipelineCurrentDealId) {
        fetch('{{ url("/pipeline") }}/' + _pipelineCurrentDealId + '/activities', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfTkn, 'Accept': 'application/json' },
            body: JSON.stringify({ type: 'note', subject: '{{ __('AI Recommendation') }}', body: action.text || action.label })
        }).then(r => {
            if (r.redirected || !r.ok) throw new Error('HTTP ' + r.status);
            return r.json();
        }).then(data => {
            if (data.success || data.id) { markPApplied(btn, '{{ __('Note Saved') }}'); }
            else { console.error('Note save response:', data); markPFailed(btn); }
        }).catch(e => { console.error('Note save error:', e); markPFailed(btn); });
    } else {
        console.error('Cannot apply action - missing dealId:', _pipelineCurrentDealId, 'leadId:', _pipelineCurrentLeadId);
        markPFailed(btn);
    }
}

function markPApplied(btn, label) {
    btn.textContent = label || '{{ __('Applied') }}';
    btn.className = 'btn btn-sm btn-success ms-2 disabled';
    btn.disabled = true;
}
function markPFailed(btn) {
    btn.textContent = '{{ __('Failed') }}';
    btn.className = 'btn btn-sm btn-outline-danger ms-2';
    setTimeout(function() { btn.textContent = '{{ __('Apply') }}'; btn.className = 'btn btn-sm btn-outline-success ms-2'; btn.disabled = false; }, 2000);
}
