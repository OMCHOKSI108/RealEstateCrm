                            addBtn.textContent = '{{ __('Failed') }}';
                            addBtn.disabled = false;
                        }
                    }).catch(function() {
                        addBtn.textContent = '{{ __('Failed') }}';
                        addBtn.disabled = false;
                    });
                });
            });
        }).catch(function() {
            loading.style.display = 'none';
            suggestTasksBtn.disabled = false;
            list.innerHTML = '<div class="text-danger small py-1">{{ __('Request failed. Try again.') }}</div>';
        });
    });
}
// AI Snapshot button
// Auto-load AI briefing
(function() {
    var briefingText = document.getElementById('ai-briefing-text');
    var briefingLoading = document.getElementById('ai-briefing-loading');
    var briefingError = document.getElementById('ai-briefing-error');
    var briefingRefresh = document.getElementById('ai-briefing-refresh');
    var briefingLinks = document.getElementById('ai-briefing-links');
    if (!briefingText) return;

    var typeLabels = { deal: '{{ ($businessMode ?? "wholesale") === "realestate" ? __("Transaction") : __("Deal") }}', lead: '{{ __("Lead") }}', buyer: '{{ ($businessMode ?? "wholesale") === "realestate" ? __("Client") : __("Buyer") }}', property: '{{ __("Property") }}' };
    var typeColors = { deal: 'bg-blue-lt', lead: 'bg-green-lt', buyer: 'bg-orange-lt', property: 'bg-cyan-lt' };
    var isRealEstate = {{ ($businessMode ?? 'wholesale') === 'realestate' ? 'true' : 'false' }};
    var fmtCur = function(v) { return v ? new Intl.NumberFormat('en-US', { style: 'currency', currency: 'USD', maximumFractionDigits: 0 }).format(v) : ''; };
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
            if (link.price) text += ' — ' + fmtCur(link.price);
            if (!isRealEstate && link.arv) text += ' — ARV ' + fmtCur(link.arv);
            if (isRealEstate && link.price) text += ' — ' + '{{ __("List") }} ' + fmtCur(link.price);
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
        var url = '{{ url("/ai/lead-briefing") }}' + (force ? '?refresh=1' : '');
        fetch(url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
            body: JSON.stringify({ lead_id: leadId })
        }).then(function(r) { return r.json(); }).then(function(res) {
            briefingLoading.style.display = 'none';
            if (res.error === 'disabled') {
                document.getElementById('ai-briefing-card').style.display = 'none'; return;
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

// AI Email Subject Lines button
var suggestSubjectsBtn = document.getElementById('ai-suggest-subjects-btn');
if (suggestSubjectsBtn) {
    suggestSubjectsBtn.addEventListener('click', function() {
        var emailBody = document.getElementById('email-body').value;
        if (!emailBody.trim()) {
            alert('{{ __('Please write the email body first, so AI can suggest relevant subject lines.') }}');
            document.getElementById('email-body').focus();
            return;
        }
        var container = document.getElementById('ai-subject-suggestions');
        var loading = document.getElementById('ai-subject-loading');
        var list = document.getElementById('ai-subject-list');
        container.style.display = 'block';
        loading.style.display = 'block';
        list.innerHTML = '';
        suggestSubjectsBtn.disabled = true;

        fetch('{{ url("/ai/email-subject-lines") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
            body: JSON.stringify({ lead_id: leadId, body: emailBody })
        }).then(function(r) { return r.json(); }).then(function(res) {
            loading.style.display = 'none';
            suggestSubjectsBtn.disabled = false;
            if (res.error) {
