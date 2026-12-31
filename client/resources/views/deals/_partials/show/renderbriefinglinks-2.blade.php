// ── Auto-load AI Briefing ───────────────────────
(function() {
    var briefingText = document.getElementById('deal-briefing-text');
    var briefingLoading = document.getElementById('deal-briefing-loading');
    var briefingError = document.getElementById('deal-briefing-error');
    var briefingRefresh = document.getElementById('deal-briefing-refresh');
    var briefingLinks = document.getElementById('deal-briefing-links');
    if (!briefingText) return;
    var csrfTkn = document.querySelector('meta[name="csrf-token"]').content;
    var fmtCur = function(v) { return v ? new Intl.NumberFormat('en-US', { style: 'currency', currency: 'USD', maximumFractionDigits: 0 }).format(v) : ''; };

    var typeLabels = { deal: '{{ ($businessMode ?? "wholesale") === "realestate" ? __("Transaction") : __("Deal") }}', lead: '{{ __("Lead") }}', buyer: '{{ ($businessMode ?? "wholesale") === "realestate" ? __("Client") : __("Buyer") }}', property: '{{ __("Property") }}' };
    var typeColors = { deal: 'bg-blue-lt', lead: 'bg-green-lt', buyer: 'bg-orange-lt', property: 'bg-cyan-lt' };
    var isRealEstate = {{ ($businessMode ?? 'wholesale') === 'realestate' ? 'true' : 'false' }};
    function renderBriefingLinks(links) {
        if (!links || !links.length) { briefingLinks.style.display = 'none'; return; }
        briefingLinks.innerHTML = '<span class="text-muted fw-bold me-1" style="font-size:0.7rem;text-transform:uppercase;letter-spacing:0.05em;align-self:center;">{{ __("Related") }}:</span>';
        briefingLinks.style.display = '';
        briefingLinks.style.borderTop = '1px solid rgba(174,62,201,0.15)';
        links.forEach(function(link) {
            var a = document.createElement(link.url ? 'a' : 'span');
            if (link.url) { a.href = link.url; a.style.cursor = 'pointer'; }
            a.className = 'badge ' + (typeColors[link.type] || 'bg-secondary-lt') + ' text-decoration-none';
            a.style.fontSize = '0.75rem';
            a.style.padding = '0.3em 0.6em';
            var prefix = typeLabels[link.type] ? typeLabels[link.type] + ': ' : '';
            var text = prefix + link.label;
            if (link.stage) text += ' — ' + link.stage;
            if (link.score) text += ' (' + link.score + '%)';
            if (link.temp) text += ' (' + link.temp + ')';
            if (!isRealEstate && link.arv) text += ' — ARV ' + fmtCur(link.arv);
            a.textContent = text;
            briefingLinks.appendChild(a);
        });
    }

    function loadBriefing(force) {
        briefingLoading.style.display = '';
        briefingText.style.display = 'none';
        briefingError.style.display = 'none';
        briefingRefresh.style.display = 'none';
        briefingLinks.style.display = 'none';
        var url = '{{ url("/ai/deal-briefing") }}' + (force ? '?refresh=1' : '');
        fetch(url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfTkn, 'Accept': 'application/json' },
            body: JSON.stringify({ deal_id: {{ $deal->id }} })
        }).then(function(r) { return r.json(); }).then(function(res) {
            briefingLoading.style.display = 'none';
            if (res.error === 'disabled') {
                document.getElementById('deal-briefing-card').style.display = 'none'; return;
            }
            if (res.briefing) {
                briefingText.textContent = res.briefing;
                briefingText.style.display = '';
                briefingRefresh.style.display = '';
                renderBriefingLinks(res.links);
            } else if (res.error) {
                briefingError.textContent = res.error;
                briefingError.style.display = '';
            }
        }).catch(function() {
            briefingLoading.style.display = 'none';
            briefingError.textContent = '{{ __('Could not load briefing.') }}';
            briefingError.style.display = '';
        });
    }
    loadBriefing(false);
    briefingRefresh.addEventListener('click', function() { loadBriefing(true); });
})();

// ── AI Functions for Deal Show ───────────────────────
document.addEventListener('DOMContentLoaded', function() {
    var dealAiModalEl = document.getElementById('deal-ai-modal');
    var dealAiModal = new bootstrap.Modal(dealAiModalEl);
    dealAiModalEl.addEventListener('hide.bs.modal', function() {
        if (dealAiModalEl.contains(document.activeElement)) document.activeElement.blur();
    });
    var csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    var dealId = {{ $deal->id }};
    var lastAiText = '';
    var lastRequestType = '';

    function showDealAiModal(title) {
        document.getElementById('deal-ai-modal-title').textContent = title;
        document.getElementById('deal-ai-loading').style.display = 'block';
        document.getElementById('deal-ai-result').style.display = 'none';
        document.getElementById('deal-ai-error').style.display = 'none';
        document.getElementById('deal-ai-copy-btn').style.display = 'none';
        document.getElementById('deal-ai-actions').style.display = 'none';
        document.getElementById('deal-ai-actions-list').innerHTML = '';
        dealAiModal.show();
    }

    var stageLabels = @json(\App\Models\Deal::stageLabels());
    var priorityLabels = { low: '{{ __('Low') }}', medium: '{{ __('Medium') }}', high: '{{ __('High') }}' };
    var priorityColors = { low: 'secondary', medium: 'warning', high: 'danger' };

    function showDealAiResult(text, actions) {
        lastAiText = text;
        document.getElementById('deal-ai-loading').style.display = 'none';
        document.getElementById('deal-ai-result').style.display = 'block';
        document.getElementById('deal-ai-text').innerHTML = window.renderAiMarkdown(text);
        document.getElementById('deal-ai-copy-btn').style.display = 'inline-block';
        renderActions(actions || []);
    }

    function renderActions(actions) {
        var container = document.getElementById('deal-ai-actions-list');
        var wrapper = document.getElementById('deal-ai-actions');
        container.innerHTML = '';
        if (!actions.length) { wrapper.style.display = 'none'; return; }
        wrapper.style.display = 'block';

        actions.forEach(function(action, idx) {
