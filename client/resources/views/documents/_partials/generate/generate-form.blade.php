<div class="col-lg-8">
        {{-- Deal Info Summary --}}
        <div class="card mb-3">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col">
                        <h3 class="mb-1">{{ $deal->title ?? ($modeTerms['deal_label'] ?? __('Deal')) }}</h3>
                        <div class="text-secondary">
                            <span class="badge bg-primary-lt me-1">{{ \App\Models\Deal::stageLabel($deal->stage) }}</span>
                            @if($deal->lead)
                                <span class="me-2">{{ __('Seller:') }} {{ $deal->lead->full_name }}</span>
                            @endif
                            @if($deal->contract_price)
                                <span>{{ __('Price:') }} {{ Fmt::currency($deal->contract_price) }}</span>
                            @endif
                        </div>
                    </div>
                    <div class="col-auto">
                        <a href="{{ route('deals.show', $deal) }}" class="btn btn-outline-secondary btn-sm">
                            {{ __('Back to Deal') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Generate New Document --}}
        <div class="card mb-3">
            <div class="card-header">
                <h3 class="card-title">{{ __('Generate New Document') }}</h3>
            </div>
            <div class="card-body">
                @if($templates->count())
                <form method="POST" action="{{ route('documents.store', $deal) }}" id="generate-form">
                    @csrf
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label required">{{ __('Select Template') }}</label>
                            <select name="template_id" id="template-select" class="form-select" required>
                                <option value="">{{ __('Choose a template...') }}</option>
                                @foreach($templates as $template)
                                    <option value="{{ $template->id }}" data-type="{{ $template->type }}">
                                        {{ $template->name }}
                                        ({{ \App\Models\DocumentTemplate::typeLabel($template->type) }})
                                        {{ $template->is_default ? ' *' : '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('Document Name') }} <small class="text-secondary">({{ __('optional') }})</small></label>
                            <input type="text" name="name" class="form-control" placeholder="{{ __('Auto-generated from template + deal name') }}">
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary" id="generate-btn" disabled>
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M14 3v4a1 1 0 0 0 1 1h4"/><path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z"/><path d="M12 11v6"/><path d="M9 14l3 -3l3 3"/></svg>
                            {{ __('Generate Document') }}
                        </button>
                        <button type="button" class="btn btn-outline-secondary" id="preview-deal-btn" disabled>
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/><path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"/></svg>
                            {{ __('Preview with Deal Data') }}
                        </button>
                    </div>
                </form>
                @else
                <div class="empty py-4">
                    <p class="empty-title">{{ __('No templates available') }}</p>
                    <p class="empty-subtitle text-secondary">
                        {{ __('Create a document template first to generate documents for this deal.') }}
                    </p>
                    <div class="empty-action">
                        <a href="{{ route('document-templates.create') }}" class="btn btn-primary">
                            {{ __('Create Template') }}
                        </a>
                    </div>
                </div>
                @endif
            </div>
        </div>

        {{-- Live Preview Area --}}
        <div class="card mb-3" id="preview-card" style="display: none;">
            <div class="card-header">
                <h3 class="card-title">{{ __('Document Preview') }}</h3>
                <div class="card-actions">
                    <button type="button" class="btn btn-sm btn-outline-secondary" id="close-preview-btn">{{ __('Close Preview') }}</button>
                </div>
            </div>
            <div class="card-body">
                <div id="preview-loading" class="text-center py-5" style="display: none;">
                    <div class="spinner-border text-primary" role="status"></div>
                    <p class="text-secondary mt-2">{{ __('Loading preview...') }}</p>
                </div>
                <div id="preview-content" style="border: 1px solid #e6e8eb; padding: 20px; background: #fff; min-height: 200px;"></div>
            </div>
        </div>
    </div>