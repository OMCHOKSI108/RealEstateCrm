// AI helpers — wrapped in DOMContentLoaded because tabler.min.js (which bundles Bootstrap) is deferred
document.addEventListener('DOMContentLoaded', function() {
var aiModalEl = document.getElementById('ai-modal');
var aiModal = new bootstrap.Modal(aiModalEl);
aiModalEl.addEventListener('hide.bs.modal', function() {
    if (aiModalEl.contains(document.activeElement)) {
        document.activeElement.blur();
    }
});
var csrfToken = document.querySelector('meta[name="csrf-token"]').content;
var leadId = {{ $lead->id }};
var lastAiResult = '';
var lastDraftType = '';
var lastRequestContext = '';

var lastAiScore = null;

function showAiModal(title) {
    document.getElementById('ai-modal-title').textContent = title;
    document.getElementById('ai-modal-loading').style.display = 'block';
    document.getElementById('ai-modal-result').style.display = 'none';
    document.getElementById('ai-modal-error').style.display = 'none';
    document.getElementById('ai-copy-btn').style.display = 'none';
    document.getElementById('ai-apply-score-btn').style.display = 'none';
    document.getElementById('ai-use-btn').style.display = 'none';
    if (document.getElementById('ai-dnc-apply-btn')) document.getElementById('ai-dnc-apply-btn').style.display = 'none';
    if (document.getElementById('ai-save-note-btn')) document.getElementById('ai-save-note-btn').style.display = 'none';
    lastAiScore = null;
    aiModal.show();
}

function showAiResult(text, showUseBtn) {
    lastAiResult = text;
    document.getElementById('ai-modal-loading').style.display = 'none';
    document.getElementById('ai-modal-result').style.display = 'block';
    document.getElementById('ai-modal-text').innerHTML = window.renderAiMarkdown(text);
    document.getElementById('ai-copy-btn').style.display = 'inline-block';
    if (showUseBtn) document.getElementById('ai-use-btn').style.display = 'inline-block';
    if (document.getElementById('ai-save-note-btn')) {
        document.getElementById('ai-save-note-btn').style.display = (lastRequestContext === 'objection') ? 'inline-block' : 'none';
    }
}

function showAiError(msg) {
    document.getElementById('ai-modal-loading').style.display = 'none';
    document.getElementById('ai-modal-error').style.display = 'block';
    document.getElementById('ai-modal-error').textContent = msg;
}

function aiRequest(url, data, title, showUseBtn) {
    showAiModal(title);
    fetch(url, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
        body: JSON.stringify(data)
    }).then(function(r) { return r.json(); }).then(function(res) {
        if (res.error) { showAiError(res.error); return; }
        var text = res.message || res.summary || res.analysis || res.responses || res.strategy || res.description || res.advice || res.digest || '';
        if (res.scoring) {
            text = '{{ __('AI Score') }}: ' + (res.scoring.score !== null ? res.scoring.score + '/100' : '{{ __('N/A') }}') + '\n';
            text += '{{ __('Confidence') }}: ' + (res.scoring.confidence || '{{ __('N/A') }}') + '\n\n';
            if (res.scoring.factors && res.scoring.factors.length) {
                text += '{{ __('Factors') }}:\n' + res.scoring.factors.map(function(f) { return '  - ' + f; }).join('\n') + '\n\n';
            }
            text += '{{ __('Recommendation') }}: ' + (res.scoring.recommendation || '{{ __('N/A') }}');
            if (res.scoring.score !== null) {
                lastAiScore = res.scoring.score;
                showAiResult(text, false);
                var applyBtn = document.getElementById('ai-apply-score-btn');
                applyBtn.style.display = 'inline-block';
                applyBtn.textContent = '{{ __('Apply Score') }} (' + res.scoring.score + '/100)';
                return;
            }
        }
        showAiResult(text, showUseBtn !== false);
    }).catch(function(e) { showAiError('{{ __('Request failed. Please try again.') }}'); });
}

// Draft Follow-Up button
var draftBtn = document.getElementById('ai-draft-btn');
if (draftBtn) {
    draftBtn.addEventListener('click', function() {
        var typeSelect = document.getElementById('activity-type-select');
        var msgType = typeSelect ? typeSelect.value : 'sms';
        var typeLabels = { sms: '{{ __('SMS Message') }}', email: '{{ __('Email') }}', voicemail: '{{ __('Voicemail Script') }}', call: '{{ __('Call Script') }}', direct_mail: '{{ __('Direct Mail') }}', note: '{{ __('Note') }}', meeting: '{{ __('Meeting Prep') }}' };
        var label = typeLabels[msgType] || msgType.toUpperCase();
        lastDraftType = msgType;
        aiRequest('{{ url("/ai/draft-followup") }}', { lead_id: leadId, type: msgType }, '{{ __('AI Draft') }}: ' + label, true);
    });
}

// Summarize Notes button
var summarizeBtn = document.getElementById('ai-summarize-btn');
if (summarizeBtn) {
    summarizeBtn.addEventListener('click', function() {
        aiRequest('{{ url("/ai/summarize-notes") }}', { lead_id: leadId }, '{{ __('AI Activity Summary') }}', false);
    });
}

// AI Score Lead button
var scoreBtn = document.getElementById('ai-score-btn');
if (scoreBtn) {
    scoreBtn.addEventListener('click', function() {
        aiRequest('{{ url("/ai/score-lead") }}', { lead_id: leadId }, '{{ __('AI Lead Scoring') }}', false);
    });
}

// Apply AI Score button
document.getElementById('ai-apply-score-btn').addEventListener('click', function() {
    var btn = this;
    if (lastAiScore === null) return;
    btn.disabled = true;
    btn.textContent = '{{ __('Saving...') }}';
    fetch('{{ url("/ai/apply-score") }}', {
        method: 'POST',
