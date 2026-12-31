<div class="offer-row border rounded p-3 mb-2 {{ $offer->status === 'accepted' ? 'border-success' : '' }}" data-offer-id="{{ $offer->id }}">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="fw-bold">{{ $offer->buyer_name }}</span>
                            @if($isBestOffer)
                                <span class="badge bg-green-lt">{{ __('Best Offer') }}</span>
                            @endif
                            <span class="badge {{ $statusBadge }}">{{ __(App\Models\DealOffer::STATUSES[$offer->status] ?? ucfirst($offer->status)) }}</span>
                            @if($isExpired)
                                <span class="badge bg-red-lt">{{ __('Expired') }}</span>
                            @endif
                        </div>
                        @if($offer->buyer_agent_name)
                            <div class="text-secondary small mt-1">
                                {{ __('Agent:') }} {{ $offer->buyer_agent_name }}
                                @if($offer->buyer_agent_phone) &middot; {{ $offer->buyer_agent_phone }} @endif
                                @if($offer->buyer_agent_email) &middot; {{ $offer->buyer_agent_email }} @endif
                            </div>
                        @endif
                    </div>
                    <div class="text-end">
                        <div class="fs-3 fw-bold text-primary">{{ Fmt::currency($offer->offer_price) }}</div>
                        @if($offer->counter_price)
                            <div class="text-secondary small">{{ __('Counter:') }} {{ Fmt::currency($offer->counter_price) }}</div>
                        @endif
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-2 mb-2">
                    @if($offer->financing_type)
                        <span class="badge bg-cyan-lt">{{ __(App\Models\DealOffer::FINANCING_TYPES[$offer->financing_type] ?? ucfirst($offer->financing_type)) }}</span>
                    @endif
                    @if($offer->earnest_money)
                        <span class="badge bg-secondary-lt">{{ __('EMD:') }} {{ Fmt::currency($offer->earnest_money) }}</span>
                    @endif
                    @if($offer->contingencies && is_array($offer->contingencies))
                        @foreach($offer->contingencies as $contingency)
                            <span class="badge bg-orange-lt">{{ __(ucwords(str_replace('_', ' ', $contingency))) }}</span>
                        @endforeach
                    @endif
                    @if($offer->expiration_date)
                        @php
                            $expirationPast = $offer->expiration_date->isPast();
                        @endphp
                        <span class="badge {{ $expirationPast ? 'bg-red-lt' : 'bg-yellow-lt' }}">
                            {{ __('Expires:') }} {{ $offer->expiration_date->format('M d, g:i A') }}
                            @if(!$expirationPast)
                                ({{ $offer->expiration_date->diffForHumans() }})
                            @endif
                        </span>
                    @endif
                </div>

                @if($offer->notes)
                    <div class="text-secondary small mb-2">{{ $offer->notes }}</div>
                @endif

                <!-- Action Buttons -->
                @if($offer->status === 'pending' || $offer->status === 'countered')
                <div class="d-flex flex-wrap gap-2 mt-2 pt-2 border-top">
                    <button type="button" class="btn btn-sm btn-outline-success offer-action-btn" data-offer-id="{{ $offer->id }}" data-action="accepted">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 12l5 5l10 -10"/></svg>
                        {{ __('Accept') }}
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-danger offer-action-btn" data-offer-id="{{ $offer->id }}" data-action="rejected">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                        {{ __('Reject') }}
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-warning offer-counter-toggle" data-offer-id="{{ $offer->id }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><polyline points="7 8 3 12 7 16"/><polyline points="17 8 21 12 17 16"/><line x1="3" y1="12" x2="21" y2="12"/></svg>
                        {{ __('Counter') }}
                    </button>
                    <div class="offer-counter-input d-none align-items-center gap-2" id="offer-counter-{{ $offer->id }}">
                        <div class="input-group input-group-sm" style="width: 160px;">
                            <span class="input-group-text">$</span>
                            <input type="number" class="form-control offer-counter-price" data-offer-id="{{ $offer->id }}" step="0.01" min="0" placeholder="{{ __('Counter price') }}">
                        </div>
                        <button type="button" class="btn btn-sm btn-warning offer-counter-submit" data-offer-id="{{ $offer->id }}">{{ __('Send') }}</button>
                    </div>
                    <button type="button" class="btn btn-sm btn-ghost-danger ms-auto offer-delete-btn" data-offer-id="{{ $offer->id }}" title="{{ __('Delete') }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="18" height="18" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><line x1="4" y1="7" x2="20" y2="7"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/><path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"/><path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"/></svg>
                    </button>
                </div>
                @else
                <div class="d-flex gap-2 mt-2 pt-2 border-top">
                    <button type="button" class="btn btn-sm btn-ghost-danger ms-auto offer-delete-btn" data-offer-id="{{ $offer->id }}" title="{{ __('Delete') }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="18" height="18" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><line x1="4" y1="7" x2="20" y2="7"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/><path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"/><path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"/></svg>
                    </button>
                </div>
                @endif
            </div>