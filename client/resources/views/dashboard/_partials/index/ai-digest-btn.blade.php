<div data-widget-section="ai-digest">
<div class="row row-deck row-cards mt-4">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-sparkles me-1" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M16 18a2 2 0 0 1 2 2a2 2 0 0 1 2 -2a2 2 0 0 1 -2 -2a2 2 0 0 1 -2 2zm0 -12a2 2 0 0 1 2 2a2 2 0 0 1 2 -2a2 2 0 0 1 -2 -2a2 2 0 0 1 -2 2zm-7 12a6 6 0 0 1 6 -6a6 6 0 0 1 -6 -6a6 6 0 0 1 -6 6a6 6 0 0 1 6 6z"/></svg>
                    {{ __('AI Weekly Digest') }}
                </h3>
                <button type="button" class="btn btn-outline-purple btn-sm" id="ai-digest-btn">{{ __('Generate Digest') }}</button>
            </div>
            <div class="card-body">
                <div id="ai-digest-loading" style="display:none;" class="text-center py-3">
                    <div class="spinner-border spinner-border-sm text-purple"></div>
                    <span class="text-secondary ms-2">{{ __('AI is analyzing your week...') }}</span>
                </div>
                <div id="ai-digest-result" style="display:none;">
                    <div style="line-height:1.6;" id="ai-digest-text"></div>
                </div>
                <div id="ai-digest-placeholder" class="text-secondary text-center py-2">
                    {{ __('Click "Generate Digest" for an AI-powered summary of your business performance this week.') }}
                </div>
                <div id="ai-digest-error" class="alert alert-danger" style="display:none;"></div>
            </div>
        </div>
    </div>
</div>
</div>