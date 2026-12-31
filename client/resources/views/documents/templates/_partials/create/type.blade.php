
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
