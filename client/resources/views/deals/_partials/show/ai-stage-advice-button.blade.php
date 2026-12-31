        lastRequestType = 'analysis';
        dealAiRequest('{{ url("/ai/analyze-deal") }}', { deal_id: dealId }, '{{ __('AI Deal Analysis') }}');
    });

    // AI Stage Advice button
    document.getElementById('ai-stage-advice-btn').addEventListener('click', function() {
        lastRequestType = 'stage-advice';
        dealAiRequest('{{ url("/ai/deal-stage-advice") }}', { deal_id: dealId }, '{{ __('AI Stage Advice') }}');
    });

    // Copy to Clipboard button
    document.getElementById('deal-ai-copy-btn').addEventListener('click', function() {
        var btn = this;
        navigator.clipboard.writeText(lastAiText).then(function() {
            btn.textContent = '{{ __('Copied!') }}';
            setTimeout(function() { btn.textContent = '{{ __('Copy to Clipboard') }}'; }, 2000);
        });
    });
}); // end DOMContentLoaded
