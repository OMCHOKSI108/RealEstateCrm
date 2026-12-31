<div class="tab-pane" id="tab-ai">
                <h4 class="mb-3">{{ __('AI Assistant Configuration') }}</h4>
                <p class="text-secondary mb-3">{{ __('Connect an AI provider to enable smart follow-up drafting, activity summarization, deal analysis, buyer outreach messaging, and AI-enhanced lead scoring. You bring your own API key — usage is billed directly by your chosen provider.') }}</p>

                <div class="row row-cards">
                    <div class="col-md-8">
                        <div class="card mb-3">
                            <div class="card-header">
                                <h5 class="card-title mb-0">{{ __('Provider Settings') }}</h5>
                                <div class="card-actions">
                                    @if($tenant->ai_provider)
                                    <form method="POST" action="{{ route('settings.toggleAi') }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm {{ $tenant->ai_enabled ? 'btn-outline-danger' : 'btn-outline-success' }}">
                                            {{ $tenant->ai_enabled ? __('Disable AI') : __('Enable AI') }}
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('settings.updateAiSettings') }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('AI Provider') }}</label>
                                        <select name="ai_provider" class="form-select" id="ai-provider-select">
                                            <option value="openai" {{ ($tenant->ai_provider ?? '') === 'openai' ? 'selected' : '' }}>{{ __('OpenAI (GPT-4o, GPT-4o mini)') }}</option>
                                            <option value="anthropic" {{ ($tenant->ai_provider ?? '') === 'anthropic' ? 'selected' : '' }}>{{ __('Anthropic (Claude)') }}</option>
                                            <option value="gemini" {{ ($tenant->ai_provider ?? '') === 'gemini' ? 'selected' : '' }}>{{ __('Google Gemini') }}</option>
                                            <option value="ollama" {{ ($tenant->ai_provider ?? '') === 'ollama' ? 'selected' : '' }}>{{ __('Ollama (Local LLM)') }}</option>
                                            <option value="custom" {{ ($tenant->ai_provider ?? '') === 'custom' ? 'selected' : '' }}>{{ __('Custom OpenAI-Compatible (LM Studio, Lemonade, LocalAI, etc.)') }}</option>
                                        </select>
                                    </div>
                                    <div class="mb-3" id="ai-key-group">
                                        <label class="form-label">{{ __('API Key') }}</label>
                                        <input type="password" name="ai_api_key" class="form-control" id="ai-api-key-input" placeholder="{{ $tenant->ai_api_key ? '••••••••••••••••' : __('Enter your API key') }}" autocomplete="off">
                                        <small class="text-secondary" id="ai-key-hint">{{ $tenant->ai_api_key ? __('Key is saved. Leave blank to keep current key.') : __('Required for cloud providers.') }}</small>
                                    </div>
                                    <div class="mb-3" id="ai-ollama-group" style="display: none;">
                                        <label class="form-label">{{ __('Ollama Server URL') }}</label>
                                        <input type="text" name="ai_ollama_url" class="form-control" id="ai-ollama-url-input" value="{{ $tenant->ai_ollama_url ?? 'http://localhost:11434' }}" placeholder="http://localhost:11434">
                                        <small class="text-secondary">{{ __('URL where your Ollama server is running.') }}</small>
                                    </div>
                                    <div class="mb-3" id="ai-custom-group" style="display: none;">
                                        <label class="form-label">{{ __('Custom API Base URL') }}</label>
                                        <input type="text" name="ai_custom_url" class="form-control" id="ai-custom-url-input" value="{{ $tenant->ai_custom_url ?? 'http://localhost:1234' }}" placeholder="http://localhost:1234">
                                        <small class="text-secondary">{{ __('Base URL of any OpenAI-compatible server (must support /v1/chat/completions). Works with LM Studio, text-generation-webui, Lemonade Server, LocalAI, vLLM, llama.cpp, etc.') }}</small>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label d-flex justify-content-between align-items-center">
                                            <span>{{ __('Model') }}</span>
                                            <button type="button" class="btn btn-sm btn-outline-secondary" id="ai-fetch-models-btn" style="display: none;">{{ __('Fetch Models') }}</button>
                                        </label>
                                        <select name="ai_model" class="form-select" id="ai-model-select" style="display: none;">
                                            <option value="">{{ __('Use default') }}</option>
                                        </select>
                                        <input type="text" name="ai_model_manual" class="form-control" id="ai-model-manual" value="{{ $tenant->ai_model }}" placeholder="{{ __('Leave blank for default') }}">
                                        <div class="d-flex justify-content-between align-items-center mt-1">
                                            <small class="text-secondary" id="ai-model-hint">{{ __('Default: OpenAI = gpt-4o-mini, Anthropic = claude-sonnet-4-6, Gemini = gemini-2.5-flash, Ollama = llama3.1') }}</small>
                                            <a href="#" class="small" id="ai-model-toggle" style="display: none;">{{ __('Switch to manual input') }}</a>
                                        </div>
                                        <div id="ai-model-loading" class="text-secondary small mt-1" style="display: none;">
                                            <div class="spinner-border spinner-border-sm me-1" role="status"></div> {{ __('Loading models...') }}
                                        </div>
                                    </div>
                                    <div class="d-flex gap-2">
                                        <button type="submit" class="btn btn-primary">{{ __('Save AI Settings') }}</button>
                                        <button type="button" class="btn btn-outline-secondary" id="ai-test-btn">{{ __('Test Connection') }}</button>
                                    </div>
                                </form>
                                <div id="ai-test-result" class="mt-2" style="display: none;"></div>
                            </div>
                        </div>

                        @if($tenant->ai_enabled)
                        <div class="card">
                            <div class="card-body">
                                <h5>{{ __('AI Features Available') }}</h5>
                                <div class="table-responsive">
                                    <table class="table table-vcenter">
                                        <thead>
                                            <tr>
                                                <th>{{ __('Feature') }}</th>
                                                <th>{{ __('Location') }}</th>
                                                <th>{{ __('Description') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td><strong>{{ __('Draft Follow-Up') }}</strong></td>
                                                <td>{{ __('Lead Detail Page') }}</td>
                                                <td>{{ __('Generate personalized SMS, email, or voicemail scripts based on lead context and activity history') }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>{{ __('Summarize Notes') }}</strong></td>
                                                <td>{{ __('Lead Detail Page') }}</td>
                                                <td>{{ __('Analyze all activities and produce a concise summary with motivation level, objections, and next steps') }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>{{ ($businessMode ?? 'wholesale') === 'realestate' ? __('Transaction Analysis') : __('Deal Analysis') }}</strong></td>
                                                <td>{{ ($businessMode ?? 'wholesale') === 'realestate' ? __('Transaction Panel') : __('Pipeline Deal Panel') }}</td>
                                                <td>{{ ($businessMode ?? 'wholesale') === 'realestate' ? __('Risk assessment, opportunity score, key concerns, and recommended actions for any transaction') : __('Risk assessment, opportunity score, key concerns, and recommended actions for any deal') }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>{{ ($businessMode ?? 'wholesale') === 'realestate' ? __('Client Outreach') : __('Buyer Outreach') }}</strong></td>
                                                <td>{{ ($businessMode ?? 'wholesale') === 'realestate' ? __('Transaction Panel') : __('Pipeline Deal Panel') }}</td>
                                                <td>{{ __('Draft professional buyer notification emails tailored to the deal and buyer preferences') }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>{{ __('AI Lead Scoring') }}</strong></td>
                                                <td>{{ __('Lead Detail Page') }}</td>
                                                <td>{{ __($businessMode === 'realestate' ? 'AI-powered motivation scoring based on notes, activities, and property details' : 'AI-powered motivation scoring based on notes, activities, and property distress signals') }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>

                    <div class="col-md-4">
                        <div class="card mb-3">
                            <div class="card-body">
                                <h5>{{ __('Status') }}</h5>
                                @if($tenant->ai_enabled && $tenant->ai_provider)
                                    <span class="badge bg-green-lt mb-2">{{ __('Active') }}</span>
                                    <p class="text-secondary mb-1"><strong>{{ __('Provider:') }}</strong> {{ __(ucfirst($tenant->ai_provider)) }}</p>
                                    <p class="text-secondary mb-1"><strong>{{ __('Model:') }}</strong> {{ $tenant->ai_model ?: __('Default') }}</p>
                                @elseif($tenant->ai_provider)
                                    <span class="badge bg-yellow-lt mb-2">{{ __('Configured but Disabled') }}</span>
                                    <p class="text-secondary">{{ __('AI features are configured but currently disabled.') }}</p>
                                @else
                                    <span class="badge bg-secondary-lt mb-2">{{ __('Not Configured') }}</span>
                                    <p class="text-secondary">{{ __('Choose a provider and enter your API key to enable AI features.') }}</p>
                                @endif
                            </div>
                        </div>
                        @if($tenant->ai_enabled)
                        <div class="card mb-3">
                            <div class="card-body">
                                <h5 class="mb-2">{{ __('Auto AI Briefings') }}</h5>
                                <p class="text-secondary mb-2" style="font-size: 0.82rem;">{{ __('Automatically load an AI-generated briefing when opening lead, deal, or buyer pages. Cached for 3 hours to minimize API costs.') }}</p>
                                <form method="POST" action="{{ route('settings.toggleAiBriefings') }}">
                                    @csrf
                                    <label class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" onchange="this.form.submit()" {{ $tenant->ai_briefings_enabled ? 'checked' : '' }}>
                                        <span class="form-check-label">{{ $tenant->ai_briefings_enabled ? __('Enabled') : __('Disabled') }}</span>
                                    </label>
                                </form>
                            </div>
                        </div>
                        @endif
                        <div class="card">
                            <div class="card-body">
                                <h5>{{ __('Provider Pricing') }}</h5>
                                <ul class="text-secondary" style="padding-left: 1.2rem;">
                                    <li><strong>{{ __('OpenAI:') }}</strong> {{ __('~$0.15-$2.50/1M tokens depending on model') }}</li>
                                    <li><strong>{{ __('Anthropic:') }}</strong> {{ __('~$0.25-$3/1M tokens depending on model') }}</li>
                                    <li><strong>{{ __('Google Gemini:') }}</strong> {{ __('Free tier available, then ~$0.075/1M tokens') }}</li>
                                    <li><strong>{{ __('Ollama:') }}</strong> {{ __('Free (runs locally on your hardware)') }}</li>
                                    <li><strong>{{ __('Custom:') }}</strong> {{ __('Depends on service (many local servers are free)') }}</li>
                                </ul>
                                <small class="text-secondary">{{ __('Each AI action uses ~500-2000 tokens. Typical cost per action: $0.001-$0.01.') }}</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>