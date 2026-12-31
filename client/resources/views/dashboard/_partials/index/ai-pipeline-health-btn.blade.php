<div data-widget-section="pipeline-health">
<div class="row row-deck row-cards mt-4">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-activity-heartbeat me-1" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 12h4l3 8l4 -16l3 8h4"/></svg>
                    {{ __('Pipeline Health') }}
                </h3>
                <button type="button" class="btn btn-outline-purple btn-sm" id="ai-pipeline-health-btn">{{ __('Run Analysis') }}</button>
            </div>
            <div class="card-body">
                <div id="ai-pipeline-health-loading" style="display:none;" class="text-center py-3">
                    <div class="spinner-border spinner-border-sm text-purple"></div>
                    <span class="text-secondary ms-2">{{ __('AI is analyzing your pipeline...') }}</span>
                </div>
                <div id="ai-pipeline-health-result" style="display:none;">
                    <div style="line-height:1.6;" id="ai-pipeline-health-text"></div>
                </div>
                <div id="ai-pipeline-health-placeholder" class="text-secondary text-center py-2">
                    {{ __('Click "Run Analysis" for an AI-powered assessment of your pipeline health, bottlenecks, and recommendations.') }}
                </div>
                <div id="ai-pipeline-health-error" class="alert alert-danger" style="display:none;"></div>
            </div>
        </div>
    </div>
</div>
</div>