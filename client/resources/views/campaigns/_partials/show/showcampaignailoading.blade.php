<script>
document.addEventListener('DOMContentLoaded', function() {
    var campaignAiModalEl = document.getElementById('campaign-ai-modal');
    var campaignAiModal = new bootstrap.Modal(campaignAiModalEl);
    campaignAiModalEl.addEventListener('hide.bs.modal', function() {
        if (campaignAiModalEl.contains(document.activeElement)) document.activeElement.blur();
    });
    var csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    var lastCampaignAiText = '';

    function showCampaignAiLoading() {
        document.getElementById('campaign-ai-loading').style.display = 'block';
        document.getElementById('campaign-ai-result').style.display = 'none';
        document.getElementById('campaign-ai-error').style.display = 'none';
        document.getElementById('campaign-ai-copy-btn').style.display = 'none';
        document.getElementById('campaign-ai-save-btn').style.display = 'none';
        campaignAiModal.show();
    }

    function showCampaignAiResult(text) {
        lastCampaignAiText = text;
        document.getElementById('campaign-ai-loading').style.display = 'none';
        document.getElementById('campaign-ai-result').style.display = 'block';
        document.getElementById('campaign-ai-text').innerHTML = window.renderAiMarkdown(text);
        document.getElementById('campaign-ai-copy-btn').style.display = 'inline-block';
        document.getElementById('campaign-ai-save-btn').style.display = 'inline-block';
    }

    function showCampaignAiError(msg) {
        document.getElementById('campaign-ai-loading').style.display = 'none';
        document.getElementById('campaign-ai-error').style.display = 'block';
        document.getElementById('campaign-ai-error').textContent = msg;
    }

    document.getElementById('campaign-ai-insights-btn').addEventListener('click', function() {
        showCampaignAiLoading();
        fetch('{{ url("/ai/campaign-insights") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ campaign_id: {{ $campaign->id }} })
        }).then(function(r) { return r.json(); }).then(function(res) {
            if (res.error) {
                showCampaignAiError(res.error);
                return;
            }
            showCampaignAiResult(res.analysis || res.message || '');
        }).catch(function() {
            showCampaignAiError('{{ __("Request failed. Please try again.") }}');
        });
    });

    document.getElementById('campaign-ai-copy-btn').addEventListener('click', function() {
        var btn = this;
        navigator.clipboard.writeText(lastCampaignAiText).then(function() {
            btn.textContent = '{{ __("Copied!") }}';
            setTimeout(function() { btn.textContent = '{{ __("Copy to Clipboard") }}'; }, 2000);
        });
    });

    document.getElementById('campaign-ai-save-btn').addEventListener('click', function() {
        var btn = this;
        btn.disabled = true;
        btn.textContent = '{{ __("Saving...") }}';
        fetch('{{ url("/ai/apply-campaign-notes") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
            body: JSON.stringify({ campaign_id: {{ $campaign->id }}, notes: lastCampaignAiText })
        }).then(function(r) { return r.json(); }).then(function(res) {
            if (res.success) {
                btn.textContent = '{{ __("Saved!") }}';
                btn.classList.remove('btn-success');
                btn.classList.add('btn-outline-success');
                setTimeout(function() { location.reload(); }, 800);
            } else {
                btn.textContent = '{{ __("Failed") }}';
                btn.disabled = false;
            }
        }).catch(function() {
            btn.textContent = '{{ __("Failed") }}';
            btn.disabled = false;
        });
    });
}); // end DOMContentLoaded
</script>