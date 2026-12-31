<div class="modal modal-blur fade" id="arv-ai-modal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ __('AI Market Analysis') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="arv-ai-loading" class="text-center py-4">
                    <div class="spinner-border text-purple" role="status"></div>
                    <p class="text-secondary mt-2">{{ __('AI is thinking...') }}</p>
                </div>
                <div id="arv-ai-result" style="display: none;">
                    <div style="line-height: 1.6;" id="arv-ai-text"></div>
                </div>
                <div id="arv-ai-error" class="alert alert-danger" style="display: none;"></div>
            </div>
            <div class="modal-footer">
                <div id="arv-ai-apply-section" style="display:none;" class="me-auto">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text">{{ __('List Price') }}</span>
                        <input type="number" class="form-control" id="arv-ai-apply-value" step="0.01" min="0" style="max-width:140px;">
                        <button type="button" class="btn btn-success" id="arv-ai-apply-btn">{{ __('Apply List Price') }}</button>
                    </div>
                </div>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('Close') }}</button>
                <button type="button" class="btn btn-primary" id="arv-ai-copy-btn" style="display: none;">{{ __('Copy to Clipboard') }}</button>
            </div>
        </div>
    </div>
</div>