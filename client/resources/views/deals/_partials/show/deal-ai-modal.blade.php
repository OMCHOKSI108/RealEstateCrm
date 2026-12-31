<div class="modal modal-blur fade" id="deal-ai-modal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deal-ai-modal-title">{{ __('AI Assistant') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="deal-ai-loading" class="text-center py-4">
                    <div class="spinner-border text-purple" role="status"></div>
                    <p class="text-secondary mt-2">{{ __('AI is thinking...') }}</p>
                </div>
                <div id="deal-ai-result" style="display: none;">
                    <div style="line-height: 1.6;" id="deal-ai-text"></div>
                </div>
                <div id="deal-ai-error" class="alert alert-danger" style="display: none;"></div>
                {{-- AI recommended actions --}}
                <div id="deal-ai-actions" class="mt-3" style="display:none;">
                    <h4 class="mb-2">{{ __('Recommended Actions') }}</h4>
                    <div id="deal-ai-actions-list"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('Close') }}</button>
                <button type="button" class="btn btn-primary" id="deal-ai-copy-btn" style="display: none;">{{ __('Copy to Clipboard') }}</button>
            </div>
        </div>
    </div>
</div>