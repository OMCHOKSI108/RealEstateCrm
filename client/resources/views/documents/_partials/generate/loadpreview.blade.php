<script>
document.addEventListener('DOMContentLoaded', function() {
    var templateSelect = document.getElementById('template-select');
    var generateBtn = document.getElementById('generate-btn');
    var previewBtn = document.getElementById('preview-deal-btn');
    var previewCard = document.getElementById('preview-card');
    var previewLoading = document.getElementById('preview-loading');
    var previewContent = document.getElementById('preview-content');
    var csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    // Enable/disable buttons on template select
    templateSelect.addEventListener('change', function() {
        var hasValue = !!this.value;
        generateBtn.disabled = !hasValue;
        previewBtn.disabled = !hasValue;

        if (hasValue) {
            loadPreview(this.value);
        }
    });

    // Preview button
    previewBtn.addEventListener('click', function() {
        if (templateSelect.value) {
            loadPreview(templateSelect.value);
        }
    });

    // Close preview
    document.getElementById('close-preview-btn').addEventListener('click', function() {
        previewCard.style.display = 'none';
    });

    function loadPreview(templateId) {
        previewCard.style.display = 'block';
        previewLoading.style.display = 'block';
        previewContent.innerHTML = '';

        fetch('{{ url("/documents/preview-deal/" . $deal->id) }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
            body: JSON.stringify({ template_id: templateId })
        })
        .then(function(r) { return r.json(); })
        .then(function(data) {
            previewLoading.style.display = 'none';
            previewContent.innerHTML = data.html || '';
        })
        .catch(function() {
            previewLoading.style.display = 'none';
            previewContent.innerHTML = '<div class="alert alert-danger">{{ __('Failed to load preview.') }}</div>';
        });
    }
});
</script>