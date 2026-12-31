<div class="position-fixed" style="bottom: 24px; right: 24px; z-index: 1050;" id="quick-add-fab">
        <div class="dropup">
            <button class="btn btn-primary btn-icon rounded-circle shadow-lg" data-bs-toggle="dropdown" data-bs-auto-close="true" aria-label="{{ __('Quick Add') }}" style="width: 48px; height: 48px;">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            </button>
            <div class="dropdown-menu dropdown-menu-end mb-1">
                <a class="dropdown-item" href="{{ route('leads.create') }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon dropdown-item-icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="9" cy="7" r="4"/><path d="M3 21v-2a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v2"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/><path d="M21 21v-2a4 4 0 0 0-3-3.85"/></svg>
                    {{ __('New Lead') }}
                </a>
                @if(auth()->user()->canManageBuyers())
                <a class="dropdown-item" href="{{ route('buyers.create') }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon dropdown-item-icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0"/><path d="M12 7v5l3 3"/></svg>
                    {{ __('New') }} {{ $modeTerms['buyer_singular'] ?? __('Buyer') }}
                </a>
                @endif
            </div>
        </div>
    </div>