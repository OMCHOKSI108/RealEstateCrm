<div class="modal modal-blur fade" id="keyboard-shortcuts-modal" tabindex="-1">
        <div class="modal-dialog modal-sm modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ __('Keyboard Shortcuts') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <table class="table table-sm table-borderless mb-0">
                        <tbody>
                            <tr><td><kbd>/</kbd></td><td>{{ __('Focus search') }}</td></tr>
                            <tr><td><kbd>c</kbd></td><td>{{ __('Create new lead') }}</td></tr>
                            <tr><td><kbd>j</kbd> / <kbd>k</kbd></td><td>{{ __('Navigate table rows') }}</td></tr>
                            <tr><td><kbd>o</kbd></td><td>{{ __('Open selected row') }}</td></tr>
                            <tr><td><kbd>?</kbd></td><td>{{ __('Show this help') }}</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>