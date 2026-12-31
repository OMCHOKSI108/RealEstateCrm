// ── AI Functions for Pipeline ───────────────────────
var _pipelineCurrentDealId = null;
var _pipelineCurrentLeadId = null;

function aiAnalyzeDeal(dealId) {
    _pipelineCurrentDealId = dealId;
    showPipelineAiModal('{{ __('AI Deal Analysis') }}');
    pipelineAiRequest('{{ url("/ai/analyze-deal") }}', { deal_id: dealId });
}

function aiDraftBuyerMsg(dealId, buyerId) {
    _pipelineCurrentDealId = dealId;
    showPipelineAiModal('{{ __('AI Buyer Outreach Draft') }}');
    pipelineAiRequest('{{ url("/ai/draft-buyer-message") }}', { deal_id: dealId, buyer_id: buyerId });
}

function aiStageAdvice(dealId) {
    _pipelineCurrentDealId = dealId;
    showPipelineAiModal('{{ __('AI Stage Advisor') }}');
    pipelineAiRequest('{{ url("/ai/deal-stage-advice") }}', { deal_id: dealId });
}

function aiExplainMatch(dealId, buyerId) {
    _pipelineCurrentDealId = dealId;
    showPipelineAiModal('{{ __('AI Buyer Match Explanation') }}');
    pipelineAiRequest('{{ url("/ai/explain-buyer-match") }}', { deal_id: dealId, buyer_id: buyerId });
}

var _pipelineAiModalInstance = null;
function showPipelineAiModal(title) {
    var modal = document.getElementById('pipeline-ai-modal');
    if (!modal) return;
    if (!_pipelineAiModalInstance) {
        _pipelineAiModalInstance = new bootstrap.Modal(modal);
        modal.addEventListener('hide.bs.modal', function() {
            if (modal.contains(document.activeElement)) document.activeElement.blur();
        });
    }
    document.getElementById('p-ai-modal-title').textContent = title;
    document.getElementById('p-ai-loading').style.display = 'block';
    document.getElementById('p-ai-result').style.display = 'none';
    document.getElementById('p-ai-error').style.display = 'none';
    document.getElementById('p-ai-copy-btn').style.display = 'none';
    document.getElementById('p-ai-actions').style.display = 'none';
    document.getElementById('p-ai-actions-list').innerHTML = '';
    _pipelineAiModalInstance.show();
}

var _pStageLabels = @json(\App\Models\Deal::stageLabels());
var _pPriorityLabels = { low: '{{ __('Low') }}', medium: '{{ __('Medium') }}', high: '{{ __('High') }}' };
var _pPriorityColors = { low: 'secondary', medium: 'warning', high: 'danger' };

function pipelineAiRequest(url, data) {
    var csrfTkn = document.querySelector('meta[name="csrf-token"]').content;
    fetch(url, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfTkn, 'Accept': 'application/json' },
        body: JSON.stringify(data)
    }).then(r => r.json()).then(res => {
        document.getElementById('p-ai-loading').style.display = 'none';
        if (res.error) {
            document.getElementById('p-ai-error').style.display = 'block';
            document.getElementById('p-ai-error').textContent = res.error;
            return;
        }
        var text = res.analysis || res.message || res.advice || res.explanation || res.strategy || res.description || '';
        document.getElementById('p-ai-result').style.display = 'block';
        document.getElementById('p-ai-text').innerHTML = window.renderAiMarkdown(text);
        document.getElementById('p-ai-copy-btn').style.display = 'inline-block';
        window._pipelineAiText = text;
        if (res.lead_id) _pipelineCurrentLeadId = res.lead_id;
        renderPipelineActions(res.actions || []);
    }).catch(() => {
        document.getElementById('p-ai-loading').style.display = 'none';
        document.getElementById('p-ai-error').style.display = 'block';
        document.getElementById('p-ai-error').textContent = '{{ __('Request failed. Please try again.') }}';
    });
}

function renderPipelineActions(actions) {
    var container = document.getElementById('p-ai-actions-list');
    var wrapper = document.getElementById('p-ai-actions');
    container.innerHTML = '';
    if (!actions.length) { wrapper.style.display = 'none'; return; }
    wrapper.style.display = 'block';

    actions.forEach(function(action) {
        var row = document.createElement('div');
        row.className = 'd-flex align-items-center justify-content-between border rounded p-2 mb-2';
        var left = document.createElement('div');
        left.className = 'd-flex align-items-center gap-2';
        var icon = '', detail = '';
        if (action.type === 'stage_change') {
            icon = '<span class="badge bg-blue-lt">{{ __('Stage') }}</span>';
            detail = '<span>' + action.label + ' &rarr; <strong>' + (_pStageLabels[action.stage] || action.stage) + '</strong></span>';
        } else if (action.type === 'create_task') {
            icon = '<span class="badge bg-yellow-lt">{{ __('Task') }}</span>';
            var pc = _pPriorityColors[action.priority] || 'secondary';
            detail = '<span>' + action.label + ' <span class="badge bg-' + pc + '-lt ms-1">' + (_pPriorityLabels[action.priority] || action.priority) + '</span> <span class="text-secondary small">(' + action.due_days + 'd)</span></span>';
        } else if (action.type === 'add_note') {
            icon = '<span class="badge bg-cyan-lt">{{ __('Note') }}</span>';
            detail = '<span>' + action.label + '</span>';
        }
        left.innerHTML = icon + detail;

        var btn = document.createElement('button');
        btn.className = 'btn btn-sm btn-outline-success ms-2';
        btn.style.whiteSpace = 'nowrap';
        btn.textContent = '{{ __('Apply') }}';
        btn.addEventListener('click', function() { applyPipelineAction(action, this); });

        row.appendChild(left);
        row.appendChild(btn);
        container.appendChild(row);
    });
