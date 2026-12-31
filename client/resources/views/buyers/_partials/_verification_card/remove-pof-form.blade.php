<div class="col-md-6">
{{-- POF Verification Card --}}
<div class="card mb-3">
    <div class="card-header">
        <h3 class="card-title">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler me-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 5h-2a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-12a2 2 0 0 0 -2 -2h-2"/><rect x="9" y="3" width="6" height="4" rx="2"/><path d="M9 14l2 2l4 -4"/></svg>
            {{ __('Proof of Funds') }}
        </h3>
    </div>
    <div class="card-body">
        @if($buyer->pof_verified)
            <div class="d-flex align-items-center mb-3">
                <span class="badge bg-green-lt me-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-inline" width="14" height="14" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 12l5 5l10 -10"/></svg>
                    {{ __('Verified') }}
                </span>
                @if($buyer->pof_verified_at)
                    <span class="text-secondary small">{{ $buyer->pof_verified_at->format('M d, Y') }}</span>
                @endif
            </div>
            @if($buyer->pof_amount)
            <div class="mb-2">
                <span class="text-secondary">{{ __('Amount:') }}</span>
                <strong>{{ Fmt::currency($buyer->pof_amount) }}</strong>
            </div>
            @endif
            @if($buyer->pof_document_path)
            <div class="mb-3">
                <a href="{{ route('buyers.downloadPof', $buyer) }}" target="_blank" class="btn btn-outline-primary btn-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2"/><polyline points="7 11 12 16 17 11"/><line x1="12" y1="4" x2="12" y2="16"/></svg>
                    {{ __('Download POF') }}
                </a>
            </div>
            @endif
            <form action="{{ url('/buyers/' . $buyer->id . '/remove-pof') }}" method="POST" id="remove-pof-form">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('{{ __('Remove POF verification?') }}')">
                    {{ __('Remove POF') }}
                </button>
            </form>
        @else
            <div class="mb-3">
                <span class="badge bg-red-lt">{{ __('Not Verified') }}</span>
            </div>
            <form action="{{ url('/buyers/' . $buyer->id . '/upload-pof') }}" method="POST" enctype="multipart/form-data" id="pof-upload-form">
                @csrf
                <div class="mb-3">
                    <label class="form-label">{{ __('POF Document') }}</label>
                    <input type="file" name="pof_document" class="form-control" accept=".pdf,.jpg,.jpeg,.png,.webp" required>
                    <div class="form-text">{{ __('PDF or image, max 10MB') }}</div>
                </div>
                <div class="mb-3">
                    <label class="form-label">{{ __('POF Amount') }}</label>
                    <input type="number" name="pof_amount" class="form-control" step="0.01" min="0" placeholder="{{ __('Available funds') }}">
                </div>
                <button type="submit" class="btn btn-primary btn-sm">{{ __('Upload & Verify') }}</button>
            </form>
        @endif
    </div>
</div>

</div>