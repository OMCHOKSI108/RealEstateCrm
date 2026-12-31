<script>
(function() {
    var briefingText = document.getElementById('buyer-briefing-text');
    var briefingLoading = document.getElementById('buyer-briefing-loading');
    var briefingError = document.getElementById('buyer-briefing-error');
    var briefingRefresh = document.getElementById('buyer-briefing-refresh');
    var briefingLinks = document.getElementById('buyer-briefing-links');
    if (!briefingText) return;
    var csrfTkn = document.querySelector('meta[name="csrf-token"]').content;

    var typeLabels = { deal: '{{ __("Deal") }}', lead: '{{ __("Lead") }}', buyer: '{{ ($businessMode ?? "wholesale") === "realestate" ? __("Client") : __("Buyer") }}', property: '{{ __("Property") }}' };
    var typeColors = { deal: 'bg-blue-lt', lead: 'bg-green-lt', buyer: 'bg-orange-lt', property: 'bg-cyan-lt' };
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
            if (link.lead) text += ' — ' + link.lead;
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
        var url = '{{ url("/ai/buyer-briefing") }}' + (force ? '?refresh=1' : '');
        fetch(url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfTkn, 'Accept': 'application/json' },
            body: JSON.stringify({ buyer_id: {{ $buyer->id }} })
        }).then(function(r) { return r.json(); }).then(function(res) {
            briefingLoading.style.display = 'none';
            if (res.error === 'disabled') {
                document.getElementById('buyer-briefing-card').style.display = 'none'; return;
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
</script>