<div class="modal modal-blur fade" id="ai-modal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="ai-modal-title">{{ __('AI Assistant') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="ai-modal-loading" class="text-center py-4">
                    <div class="spinner-border text-purple" role="status"></div>
                    <p class="text-secondary mt-2">{{ __('AI is thinking...') }}</p>
                </div>
                <div id="ai-modal-result" style="display: none;">
                    <div style="line-height: 1.6;" id="ai-modal-text"></div>
                </div>
                <div id="ai-modal-error" class="alert alert-danger" style="display: none;"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('Close') }}</button>
                <button type="button" class="btn btn-danger" id="ai-dnc-apply-btn" style="display: none;">{{ __('Mark as DNC') }}</button>
                <button type="button" class="btn btn-success" id="ai-save-note-btn" style="display: none;">{{ __('Save as Activity Note') }}</button>
                <button type="button" class="btn btn-primary" id="ai-copy-btn" style="display: none;">{{ __('Copy to Clipboard') }}</button>
                <button type="button" class="btn btn-success" id="ai-apply-score-btn" style="display: none;">{{ __('Apply Score') }}</button>
                <button type="button" class="btn btn-primary" id="ai-use-btn" style="display: none;">{{ __('Use in Activity Form') }}</button>
            </div>
        </div>
    </div>
</div>