    }

    // Restore active tab from query parameter or sessionStorage
    var urlParams = new URLSearchParams(window.location.search);
    var tabFromUrl = urlParams.get('tab');
    var activeTab = tabFromUrl || sessionStorage.getItem('settings_active_tab');
    if (activeTab) {
        var tabLink = document.querySelector('a[href="#tab-' + activeTab + '"]');
        if (tabLink) {
            var tab = new bootstrap.Tab(tabLink);
            tab.show();
        }
        sessionStorage.setItem('settings_active_tab', activeTab);
    }
    // Strip tab param from URL so it doesn't override sessionStorage on refresh
    if (tabFromUrl) {
        urlParams.delete('tab');
        var cleanUrl = window.location.pathname + (urlParams.toString() ? '?' + urlParams.toString() : '');
        window.history.replaceState(null, '', cleanUrl);
    }
    // Save active tab to sessionStorage on tab change
    document.querySelectorAll('[data-bs-toggle="tab"]').forEach(function(el) {
        el.addEventListener('shown.bs.tab', function(e) {
            var tabId = e.target.getAttribute('href').replace('#tab-', '');
            sessionStorage.setItem('settings_active_tab', tabId);
        });
    });

    var systemTab = document.querySelector('a[href="#tab-system"]');
    if (systemTab) {
        systemTab.addEventListener('shown.bs.tab', function () {
            loadSystemHealth();
        });

        if (document.querySelector('#tab-system.active, #tab-system.show')) {
            loadSystemHealth();
        }
    }
});

// ── AI Settings ──────────────────────────────────────
var providerSelect = document.getElementById('ai-provider-select');
var keyGroup = document.getElementById('ai-key-group');
var ollamaGroup = document.getElementById('ai-ollama-group');
var customGroup = document.getElementById('ai-custom-group');
var modelSelect = document.getElementById('ai-model-select');
var modelManual = document.getElementById('ai-model-manual');
var modelToggle = document.getElementById('ai-model-toggle');
var fetchModelsBtn = document.getElementById('ai-fetch-models-btn');
var modelLoading = document.getElementById('ai-model-loading');
var keyHint = document.getElementById('ai-key-hint');
var usingDropdown = false;
var currentModel = @json($tenant->ai_model ?? '');

function toggleAiFields() {
    if (!providerSelect) return;
    var val = providerSelect.value;
    keyGroup.style.display = (val === 'ollama') ? 'none' : 'block';
    ollamaGroup.style.display = (val === 'ollama') ? 'block' : 'none';
    customGroup.style.display = (val === 'custom') ? 'block' : 'none';
    fetchModelsBtn.style.display = 'inline-block';

    // Update key hint for custom provider
    if (val === 'custom') {
        keyHint.textContent = '{{ __('Optional. Some local servers do not require an API key.') }}';
    } else if (val === 'ollama') {
        keyHint.textContent = '{{ __('Not needed for Ollama.') }}';
    } else {
        keyHint.textContent = '{{ $tenant->ai_api_key ? __('Key is saved. Leave blank to keep current key.') : __('Required for cloud providers.') }}';
    }

    // Reset to manual mode when switching providers
    switchToManual();
}

function switchToDropdown(models) {
    usingDropdown = true;
    modelSelect.innerHTML = '<option value="">{{ __('Use default') }}</option>';
    models.forEach(function(m) {
        var opt = document.createElement('option');
        opt.value = m.id;
        opt.textContent = m.name;
        if (m.id === currentModel) opt.selected = true;
        modelSelect.appendChild(opt);
    });
    modelSelect.style.display = 'block';
    modelSelect.name = 'ai_model';
    modelManual.style.display = 'none';
    modelManual.name = '';
    modelToggle.style.display = 'inline';
    modelToggle.textContent = '{{ __('Switch to manual input') }}';
}

function switchToManual() {
    usingDropdown = false;
    modelSelect.style.display = 'none';
    modelSelect.name = '';
    modelManual.style.display = 'block';
    modelManual.name = 'ai_model';
    if (modelToggle) {
        modelToggle.style.display = usingDropdown ? 'inline' : 'none';
        modelToggle.textContent = '{{ __('Switch to manual input') }}';
    }
}

function fetchModels() {
    var provider = providerSelect.value;
    var apiKey = document.getElementById('ai-api-key-input').value;
    var ollamaUrl = document.getElementById('ai-ollama-url-input').value;
    var customUrl = document.getElementById('ai-custom-url-input').value;

    modelLoading.style.display = 'block';
    fetchModelsBtn.disabled = true;

    fetch('{{ route("ai.listModels") }}', {
