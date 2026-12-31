        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json',
        },
        body: JSON.stringify({ provider: provider, api_key: apiKey || null, ollama_url: ollamaUrl, custom_url: customUrl })
    }).then(function(r) { return r.json(); }).then(function(data) {
        modelLoading.style.display = 'none';
        fetchModelsBtn.disabled = false;
        if (data.success && data.models && data.models.length > 0) {
            switchToDropdown(data.models);
        } else {
            switchToManual();
            modelManual.placeholder = '{{ __('No models found — enter model name manually') }}';
        }
    }).catch(function() {
        modelLoading.style.display = 'none';
        fetchModelsBtn.disabled = false;
        switchToManual();
    });
}

if (providerSelect) {
    providerSelect.addEventListener('change', toggleAiFields);
    toggleAiFields();
}

if (fetchModelsBtn) {
    fetchModelsBtn.addEventListener('click', fetchModels);
}

if (modelToggle) {
    modelToggle.addEventListener('click', function(e) {
        e.preventDefault();
        if (usingDropdown) {
            // Copy selected value to manual input
            if (modelSelect.value) modelManual.value = modelSelect.value;
            switchToManual();
            modelToggle.textContent = '{{ __('Switch to dropdown') }}';
            modelToggle.style.display = 'inline';
            usingDropdown = false;
        } else {
            fetchModels();
        }
    });
}

// ── Language File Manager ─────────────────────────────
(function() {
    var csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    var langFilesTable = document.getElementById('lang-files-table');
    var langEditorCard = document.getElementById('lang-editor-card');
    var langEditorTitle = document.getElementById('lang-editor-title');
    var langEditorProgress = document.getElementById('lang-editor-progress');
    var langEditorTable = document.getElementById('lang-editor-table');
    var langEditorSearch = document.getElementById('lang-editor-search');
    var langEditorSave = document.getElementById('lang-editor-save');
    var langEditorSaveBottom = document.getElementById('lang-editor-save-bottom');
    var langEditorFeedback = document.getElementById('lang-editor-feedback');
    var langUploadBtn = document.getElementById('lang-upload-btn');
    var langUploadInput = document.getElementById('lang-upload-input');
    var langUploadFeedback = document.getElementById('lang-upload-feedback');
    var currentLangCode = null;
    var langTabLoaded = false;

    function showFeedback(el, msg, isError) {
        el.style.display = 'block';
        el.innerHTML = '<span class="badge ' + (isError ? 'bg-red-lt' : 'bg-green-lt') + '">' + msg + '</span>';
        setTimeout(function() { el.style.display = 'none'; }, 5000);
    }

    function loadLanguageList() {
        fetch('{{ route("settings.getLanguages") }}', {
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken }
        })
        .then(function(r) { return r.json(); })
        .then(function(data) {
            var tbody = langFilesTable.querySelector('tbody');
            if (!data.languages || data.languages.length === 0) {
                tbody.innerHTML = '<tr><td colspan="4" class="text-secondary">{{ __('No language files found.') }}</td></tr>';
                return;
            }
            var html = '';
            data.languages.forEach(function(lang) {
                var isEn = lang.code === 'en';
                html += '<tr>';
                html += '<td><span class="badge bg-blue-lt">' + lang.code + '</span></td>';
                html += '<td>' + lang.file + '</td>';
                html += '<td><span class="badge bg-azure-lt">' + lang.count + ' {{ __('strings') }}</span></td>';
                html += '<td>';
                if (isEn) {
                    html += '<span class="text-secondary">{{ __('Base reference') }}</span>';
                } else {
                    html += '<button type="button" class="btn btn-sm btn-outline-primary lang-edit-btn" data-code="' + lang.code + '">{{ __('Edit') }}</button>';
                }
                html += '</td>';
                html += '</tr>';
            });
            tbody.innerHTML = html;

            // Attach click handlers
            tbody.querySelectorAll('.lang-edit-btn').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    loadLanguageEditor(this.getAttribute('data-code'));
                });
            });
        })
        .catch(function() {
            langFilesTable.querySelector('tbody').innerHTML = '<tr><td colspan="4" class="text-danger">{{ __('Error loading language files.') }}</td></tr>';
        });
    }

    function loadLanguageEditor(code) {
        currentLangCode = code;
