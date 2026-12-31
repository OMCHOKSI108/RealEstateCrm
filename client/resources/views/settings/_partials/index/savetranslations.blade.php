        langEditorCard.style.display = 'block';
        langEditorTitle.textContent = '{{ __('Edit Language') }}: ' + code;
        langEditorTable.querySelector('tbody').innerHTML = '<tr><td colspan="2" class="text-secondary">{{ __('Loading...') }}</td></tr>';
        langEditorFeedback.style.display = 'none';

        fetch('{{ url("settings/languages") }}/' + code, {
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken }
        })
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (data.error) {
                langEditorTable.querySelector('tbody').innerHTML = '<tr><td colspan="2" class="text-danger">' + data.error + '</td></tr>';
                return;
            }

            langEditorProgress.textContent = data.translated + '/' + data.total + ' {{ __('translated') }}';

            var html = '';
            data.translations.forEach(function(item) {
                var escapedKey = item.key.replace(/"/g, '&quot;').replace(/'/g, '&#39;');
                var escapedEn = item.en.replace(/</g, '&lt;').replace(/>/g, '&gt;');
                var escapedTrans = (item.translation || '').replace(/"/g, '&quot;');
                html += '<tr class="lang-row" data-search="' + escapedKey.toLowerCase() + ' ' + escapedEn.toLowerCase() + ' ' + escapedTrans.toLowerCase() + '">';
                html += '<td><small class="text-secondary">' + escapedEn + '</small></td>';
                html += '<td><input type="text" class="form-control form-control-sm lang-translation-input" data-key="' + escapedKey + '" value="' + escapedTrans + '"></td>';
                html += '</tr>';
            });
            langEditorTable.querySelector('tbody').innerHTML = html;

            // Scroll to editor
            langEditorCard.scrollIntoView({ behavior: 'smooth', block: 'start' });
        })
        .catch(function() {
            langEditorTable.querySelector('tbody').innerHTML = '<tr><td colspan="2" class="text-danger">{{ __('Error loading translations.') }}</td></tr>';
        });
    }

    function saveTranslations() {
        if (!currentLangCode) return;

        var translations = {};
        langEditorTable.querySelectorAll('.lang-translation-input').forEach(function(input) {
            var key = input.getAttribute('data-key');
            var val = input.value;
            if (val !== '') {
                translations[key] = val;
            }
        });

        langEditorSave.disabled = true;
        langEditorSaveBottom.disabled = true;
        langEditorSave.textContent = '{{ __('Saving...') }}';
        langEditorSaveBottom.textContent = '{{ __('Saving...') }}';

        fetch('{{ url("settings/languages") }}/' + currentLangCode, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({ translations: translations })
        })
        .then(function(r) { return r.json(); })
        .then(function(data) {
            langEditorSave.disabled = false;
            langEditorSaveBottom.disabled = false;
            langEditorSave.textContent = '{{ __('Save Changes') }}';
            langEditorSaveBottom.textContent = '{{ __('Save Changes') }}';

            if (data.success) {
                showFeedback(langEditorFeedback, '{{ __('Translations saved successfully.') }}', false);
                // Update progress count
                var count = Object.keys(translations).length;
                var total = langEditorTable.querySelectorAll('.lang-translation-input').length;
                langEditorProgress.textContent = count + '/' + total + ' {{ __('translated') }}';
                // Refresh the file list to update counts
                loadLanguageList();
            } else {
                showFeedback(langEditorFeedback, data.error || '{{ __('Error saving translations.') }}', true);
            }
        })
        .catch(function() {
            langEditorSave.disabled = false;
            langEditorSaveBottom.disabled = false;
            langEditorSave.textContent = '{{ __('Save Changes') }}';
            langEditorSaveBottom.textContent = '{{ __('Save Changes') }}';
            showFeedback(langEditorFeedback, '{{ __('Network error.') }}', true);
        });
    }

    // Search/filter
    if (langEditorSearch) {
        langEditorSearch.addEventListener('input', function() {
            var query = this.value.toLowerCase();
            langEditorTable.querySelectorAll('.lang-row').forEach(function(row) {
                var searchText = row.getAttribute('data-search') || '';
                row.style.display = (query === '' || searchText.indexOf(query) !== -1) ? '' : 'none';
            });
        });
    }

    // Save buttons
    if (langEditorSave) langEditorSave.addEventListener('click', saveTranslations);
    if (langEditorSaveBottom) langEditorSaveBottom.addEventListener('click', saveTranslations);

    // Upload handler
    if (langUploadBtn) {
        langUploadBtn.addEventListener('click', function() {
            var file = langUploadInput.files[0];
            if (!file) {
                showFeedback(langUploadFeedback, '{{ __('Please select a .json file.') }}', true);
                return;
            }

