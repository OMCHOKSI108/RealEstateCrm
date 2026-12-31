@php
    $offers = $deal->offers ?? collect();
    $offerCount = $offers->count();
    $bestOfferPrice = $offers->max('offer_price');
@endphp

<div class="card mb-3" id="offers-card">
    <div class="card-header">
        <h3 class="card-title">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-cash me-1" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="2"/><path d="M6 12h.01M18 12h.01"/></svg>
            {{ __('Offers') }}
            @if($offerCount > 0)
            <span class="badge bg-blue-lt ms-2">{{ $offerCount }}</span>
            @endif
        </h3>
        <div class="card-actions">
            <button type="button" class="btn btn-sm btn-primary" id="offers-toggle-form-btn">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                {{ __('Add Offer') }}
            </button>
        </div>
    </div>
    <div class="card-body">
        <!-- Add Offer Form (Collapsible) -->
        @include('deals._partials._offers.offers-form-wrapper')

        @if($offerCount === 0)
            <p class="text-secondary text-center py-2">{{ __('No offers received yet.') }}</p>
        @else
            @foreach($offers->sortByDesc('offer_price') as $offer)
            @php
                $statusColors = [
                    'pending' => 'bg-blue-lt',
                    'countered' => 'bg-yellow-lt',
                    'accepted' => 'bg-green-lt',
                    'rejected' => 'bg-red-lt',
                    'withdrawn' => 'bg-secondary-lt',
                    'expired' => 'bg-secondary-lt',
                ];
                $statusBadge = $statusColors[$offer->status] ?? 'bg-secondary-lt';
                $isBestOffer = (float) $offer->offer_price === (float) $bestOfferPrice && $offer->status === 'pending';
                $isExpired = $offer->is_expired;
            @endphp
            @include('deals._partials._offers.offer-id')
            @endforeach
        @endif
    </div>
</div>

@push('scripts')
@include('deals._partials._offers.toggle-add-offer-form')
@endpush
