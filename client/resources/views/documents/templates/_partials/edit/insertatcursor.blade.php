<script>
document.addEventListener('DOMContentLoaded', function() {
    var textarea = document.getElementById('template-content');
    var previewModal = new bootstrap.Modal(document.getElementById('preview-modal'));

    // Starter template data
    var starterTemplates = @json($starterTemplates);

    // Insert merge field at cursor position
    document.querySelectorAll('.merge-field-btn').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            var field = '{' + '{' + this.getAttribute('data-field') + '}' + '}';
            insertAtCursor(textarea, field);
            textarea.focus();
        });
    });

    function insertAtCursor(el, text) {
        var start = el.selectionStart;
        var end = el.selectionEnd;
        var before = el.value.substring(0, start);
        var after = el.value.substring(end);
        el.value = before + text + after;
        el.selectionStart = el.selectionEnd = start + text.length;
        el.dispatchEvent(new Event('input'));
    }

    // Load starter template
    document.querySelectorAll('.starter-template-btn').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            var key = this.getAttribute('data-template-key');
            if (starterTemplates[key]) {
                if (textarea.value.trim() && !confirm('{{ __('This will replace the current content. Continue?') }}')) {
                    return;
                }
                textarea.value = starterTemplates[key].content;
            }
        });
    });

    // Preview button — uses existing template ID for preview
    document.getElementById('preview-btn').addEventListener('click', function() {
        var content = textarea.value.trim();
        if (!content) {
            alert('{{ __('Please enter template content first.') }}');
            return;
        }

        document.getElementById('preview-loading').style.display = 'block';
        document.getElementById('preview-content').innerHTML = '';
        previewModal.show();

        fetch('{{ url("/document-templates/" . $template->id . "/preview") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
            },
            body: JSON.stringify({ content: content })
        })
        .then(function(r) { return r.json(); })
        .then(function(data) {
            document.getElementById('preview-loading').style.display = 'none';
            document.getElementById('preview-content').innerHTML = data.html || '';
        })
        .catch(function() {
            document.getElementById('preview-loading').style.display = 'none';
            document.getElementById('preview-content').innerHTML = '<div class="alert alert-danger">{{ __('Preview failed. Please try again.') }}</div>';
        });
    });

    // Keyboard shortcuts
    textarea.addEventListener('keydown', function(e) {
        if (e.ctrlKey && e.shiftKey && e.key === 'P') {
            e.preventDefault();
            document.getElementById('preview-btn').click();
        }
        if (e.key === 'Tab') {
            e.preventDefault();
            insertAtCursor(this, '    ');
        }
    });

    // AI Draft Document
    var aiDraftBtn = document.getElementById('ai-draft-doc-btn');
    if (aiDraftBtn) {
        var aiPanel = document.getElementById('ai-draft-panel');
        var aiPromptInput = document.getElementById('ai-draft-prompt');
        var aiGenerateBtn = document.getElementById('ai-draft-generate-btn');
        var aiCloseBtn = document.getElementById('ai-draft-close');
        var aiLoading = document.getElementById('ai-draft-loading');
        var aiError = document.getElementById('ai-draft-error');
        var aiAppendCheck = document.getElementById('ai-draft-append');

        aiDraftBtn.addEventListener('click', function() {
            aiPanel.style.display = aiPanel.style.display === 'none' ? 'block' : 'none';
            if (aiPanel.style.display === 'block') {
                aiPromptInput.focus();
            }
        });

        aiCloseBtn.addEventListener('click', function() {
            aiPanel.style.display = 'none';
        });

        aiPromptInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                aiGenerateBtn.click();
            }
        });

        aiGenerateBtn.addEventListener('click', function() {
            var prompt = aiPromptInput.value.trim();
            if (!prompt) {
                aiError.textContent = '{{ __('Please describe what you want the document to contain.') }}';
                aiError.style.display = 'block';
                aiPromptInput.focus();
                return;
            }

            var typeSelect = document.querySelector('select[name="type"]');
            var templateType = typeSelect ? typeSelect.value : '';

            aiError.style.display = 'none';
            aiLoading.style.display = 'inline-block';
            aiGenerateBtn.disabled = true;
            aiDraftBtn.disabled = true;

            fetch('{{ url("/ai/draft-document") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    template_type: templateType,
                    prompt: prompt
                })
            })
            .then(function(r) {
                if (!r.ok) throw new Error(r.statusText);
                return r.json();
            })
            .then(function(res) {
                aiLoading.style.display = 'none';
                aiGenerateBtn.disabled = false;
                aiDraftBtn.disabled = false;

                if (res.content) {
                    if (aiAppendCheck.checked && textarea.value.trim()) {
                        textarea.value = textarea.value + '\n\n' + res.content;
                    } else {
                        textarea.value = res.content;
                    }
                    textarea.dispatchEvent(new Event('input'));
                    aiPromptInput.value = '';
                    aiPanel.style.display = 'none';
                    textarea.focus();
                } else {
                    aiError.textContent = res.error || '{{ __('AI did not return content. Please try again.') }}';
                    aiError.style.display = 'block';
                }
            })
            .catch(function(err) {
                aiLoading.style.display = 'none';
                aiGenerateBtn.disabled = false;
                aiDraftBtn.disabled = false;
                aiError.textContent = '{{ __('AI draft failed. Please check your AI settings and try again.') }}';
                aiError.style.display = 'block';
            });
        });
    }
});
</script>