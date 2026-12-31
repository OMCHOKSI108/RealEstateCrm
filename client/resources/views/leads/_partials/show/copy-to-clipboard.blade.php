        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
        body: JSON.stringify({ lead_id: leadId, score: lastAiScore })
    }).then(function(r) { return r.json(); }).then(function(res) {
        if (res.success) {
            btn.textContent = '{{ __('Score Applied!') }}';
            btn.classList.remove('btn-success');
            btn.classList.add('btn-outline-success');
            setTimeout(function() { location.reload(); }, 800);
        } else {
            btn.textContent = '{{ __('Failed') }}';
            btn.disabled = false;
        }
    }).catch(function() {
        btn.textContent = '{{ __('Failed') }}';
        btn.disabled = false;
    });
});

// Copy to clipboard
document.getElementById('ai-copy-btn').addEventListener('click', function() {
    navigator.clipboard.writeText(lastAiResult).then(function() {
        var btn = document.getElementById('ai-copy-btn');
        btn.textContent = '{{ __('Copied!') }}';
        setTimeout(function() { btn.textContent = '{{ __('Copy to Clipboard') }}'; }, 2000);
    });
});

// Use in Activity Form
document.getElementById('ai-use-btn').addEventListener('click', function() {
    var bodyField = document.querySelector('textarea[name="body"]');
    if (bodyField) {
        bodyField.value = lastAiResult;
        bodyField.rows = Math.min(10, lastAiResult.split('\n').length + 1);
    }
    // Auto-fill subject based on draft type
    var subjectField = document.querySelector('input[name="subject"]');
    if (subjectField && lastDraftType) {
        var leadName = @json($lead->first_name);
        var subjects = {
            sms: 'SMS follow-up re: {{ $lead->property->address ?? "property" }}',
            email: 'Follow-up on {{ $lead->property->address ?? "your property" }}',
            voicemail: 'Voicemail left re: {{ $lead->property->address ?? "property" }}',
            call: 'Call script re: {{ $lead->property->address ?? "property" }}',
            direct_mail: 'Direct mail sent re: {{ $lead->property->address ?? "property" }}',
            note: 'AI strategy notes for ' + leadName,
            meeting: 'Meeting prep for ' + leadName
        };
        subjectField.value = subjects[lastDraftType] || 'AI-drafted ' + lastDraftType + ' follow-up';
    }
    aiModal.hide();
});
// DNC Risk Check button
var dncBtn = document.getElementById('ai-dnc-risk-btn');
if (dncBtn) {
    dncBtn.addEventListener('click', function() {
        showAiModal('{{ __('AI DNC Risk Check') }}');
        fetch('{{ url("/ai/dnc-risk-check") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
            body: JSON.stringify({ lead_id: leadId })
        }).then(r => r.json()).then(res => {
            if (res.error) { showAiError(res.error); return; }
            var r = res.risk;
            var text = '{{ __('Risk Level') }}: ' + (r.risk_level || '{{ __('unknown') }}').toUpperCase() + '\n\n';
            if (r.flags && r.flags.length) {
                text += '{{ __('Flags') }}:\n' + r.flags.map(function(f) { return '  - ' + f; }).join('\n') + '\n\n';
            }
            text += '{{ __('Recommendation') }}: ' + (r.recommendation || '{{ __('N/A') }}');
            showAiResult(text, false);
            // Show Mark as DNC button if risk is high or medium
            var dncApplyBtn = document.getElementById('ai-dnc-apply-btn');
            if (dncApplyBtn) {
                dncApplyBtn.style.display = (r.risk_level === 'high' || r.risk_level === 'medium') ? 'inline-block' : 'none';
            }
        }).catch(function() { showAiError('{{ __('Request failed.') }}'); });
    });
}

// Objection Responses button
var objBtn = document.getElementById('ai-objections-btn');
if (objBtn) {
    objBtn.addEventListener('click', function() {
        lastRequestContext = 'objection';
        aiRequest('{{ url("/ai/objection-responses") }}', { lead_id: leadId }, '{{ __('AI Objection Responses') }}', false);
    });
}

// Mark as DNC from AI
var dncApplyBtn = document.getElementById('ai-dnc-apply-btn');
if (dncApplyBtn) {
    dncApplyBtn.addEventListener('click', function() {
        if (!confirm('{{ __('Mark this lead as Do Not Contact? This will prevent future outreach.') }}')) return;
        var btn = this;
        btn.disabled = true;
        btn.textContent = '{{ __('Marking...') }}';
        fetch('{{ url("/ai/apply-lead-dnc") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
            body: JSON.stringify({ lead_id: leadId })
        }).then(function(r) { return r.json(); }).then(function(res) {
            if (res.success) {
                btn.textContent = '{{ __('Marked!') }}';
                btn.classList.remove('btn-danger');
                btn.classList.add('btn-outline-danger');
                setTimeout(function() { location.reload(); }, 800);
            } else {
                btn.textContent = '{{ __('Failed') }}';
                btn.disabled = false;
            }
        }).catch(function() {
            btn.textContent = '{{ __('Failed') }}';
            btn.disabled = false;
        });
    });
}
