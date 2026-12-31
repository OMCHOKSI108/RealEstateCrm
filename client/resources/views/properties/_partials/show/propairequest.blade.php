<script>
document.addEventListener('DOMContentLoaded', function() {
    var propId = {{ $property->id }};
    var csrf = document.querySelector('meta[name="csrf-token"]').content;
    var propAiModalEl = document.getElementById('prop-ai-modal');
    var modal = new bootstrap.Modal(propAiModalEl);
    propAiModalEl.addEventListener('hide.bs.modal', function() {
        if (propAiModalEl.contains(document.activeElement)) document.activeElement.blur();
    });
    var lastText = '';
    var lastPropAction = '';

    function propAiRequest(url, data, title) {
        document.getElementById('prop-ai-title').textContent = title;
        document.getElementById('prop-ai-loading').style.display = 'block';
        document.getElementById('prop-ai-result').style.display = 'none';
        document.getElementById('prop-ai-error').style.display = 'none';
        document.getElementById('prop-ai-copy').style.display = 'none';
        document.getElementById('prop-ai-save-notes').style.display = 'none';
        modal.show();
        fetch(url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
            body: JSON.stringify(data)
        }).then(r => r.json()).then(res => {
            document.getElementById('prop-ai-loading').style.display = 'none';
            if (res.error) {
                document.getElementById('prop-ai-error').style.display = 'block';
                document.getElementById('prop-ai-error').textContent = res.error;
                return;
            }
            lastText = res.strategy || res.description || '';
            document.getElementById('prop-ai-result').style.display = 'block';
            document.getElementById('prop-ai-text').innerHTML = window.renderAiMarkdown(lastText);
            document.getElementById('prop-ai-copy').style.display = 'inline-block';
            document.getElementById('prop-ai-save-notes').style.display = 'inline-block';
        }).catch(() => {
            document.getElementById('prop-ai-loading').style.display = 'none';
            document.getElementById('prop-ai-error').style.display = 'block';
            document.getElementById('prop-ai-error').textContent = '{{ __('Request failed.') }}';
        });
    }

    document.getElementById('ai-offer-strategy-btn').addEventListener('click', function() {
        lastPropAction = 'strategy';
        propAiRequest('{{ url("/ai/offer-strategy") }}', { property_id: propId }, '{{ __('AI Offer Strategy') }}');
    });
    document.getElementById('ai-property-desc-btn').addEventListener('click', function() {
        lastPropAction = 'description';
        propAiRequest('{{ url("/ai/property-description") }}', { property_id: propId }, '{{ __('AI Property Description') }}');
    });
    document.getElementById('prop-ai-copy').addEventListener('click', function() {
        navigator.clipboard.writeText(lastText).then(() => {
            this.textContent = '{{ __('Copied!') }}';
            setTimeout(() => { this.textContent = '{{ __('Copy to Clipboard') }}'; }, 2000);
        });
    });
    document.getElementById('prop-ai-save-notes').addEventListener('click', function() {
        var btn = this;
        btn.disabled = true;
        btn.textContent = '{{ __('Saving...') }}';
        fetch('{{ url("/ai/apply-property-field") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
            body: JSON.stringify({ property_id: propId, field: 'notes', value: lastText, append: true })
        }).then(function(r) { return r.json(); }).then(function(res) {
            if (res.success) {
                btn.textContent = '{{ __('Saved!') }}';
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
});
</script>