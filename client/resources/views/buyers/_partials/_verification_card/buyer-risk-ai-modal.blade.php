<div class="modal modal-blur fade" id="buyer-risk-ai-modal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ __('AI Risk Assessment') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="buyer-risk-ai-loading" class="text-center py-4">
                    <div class="spinner-border text-purple" role="status"></div>
                    <p class="text-secondary mt-2">{{ __('AI is thinking...') }}</p>
                </div>
                <div id="buyer-risk-ai-result" style="display: none;">
                    <div style="line-height: 1.6;" id="buyer-risk-ai-text"></div>
                </div>
                <div id="buyer-risk-ai-error" class="alert alert-danger" style="display: none;"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success" id="buyer-risk-ai-save-btn" style="display: none;">{{ __('Save to Notes') }}</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('Close') }}</button>
                <button type="button" class="btn btn-primary" id="buyer-risk-ai-copy-btn" style="display: none;">{{ __('Copy to Clipboard') }}</button>
            </div>
        </div>
    </div>
</div>