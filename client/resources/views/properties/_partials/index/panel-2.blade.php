<div class="editorial-collection">
        @forelse($properties as $property)
            <article class="editorial-listing">
                <a class="editorial-listing-media" href="{{ route('properties.show', $property) }}" aria-label="{{ __('View property') }}: {{ $property->full_address }}">
                    <x-property-photograph :photo="$property->lead?->photos->first()" :address="$property->full_address" :priority="$loop->first" />
                </a>
                <div>
                    <span class="editorial-kicker">{{ str_pad((string) (($properties->firstItem() ?? 1) + $loop->index), 2, '0', STR_PAD_LEFT) }} / {{ __(ucwords(str_replace('_', ' ', $property->property_type ?? 'Property'))) }}</span>
                    <h2 class="editorial-listing-title"><a href="{{ route('properties.show', $property) }}">{{ $property->address }}</a></h2>
                    <p class="editorial-listing-location">{{ $property->city }}, {{ $property->state }} {{ $property->zip_code }}</p>
                    @php $displayPrice = ($businessMode ?? 'wholesale') === 'realestate' ? $property->list_price : $property->estimated_value; @endphp
                    @if($displayPrice !== null)
                        <div class="editorial-property-price">{{ Fmt::currency($displayPrice) }}</div>
                        <span class="text-secondary small">{{ ($businessMode ?? 'wholesale') === 'realestate' ? __('List Price') : __('Est. Value') }}</span>
                    @endif
                    <ul class="editorial-property-facts">
                        @if($property->bedrooms !== null)<li>{{ $property->bedrooms }} {{ __('Beds') }}</li>@endif
                        @if($property->bathrooms !== null)<li>{{ $property->bathrooms }} {{ __('Baths') }}</li>@endif
                        @if($property->square_footage)<li>{{ Fmt::area($property->square_footage) }}</li>@endif
                        @if($property->year_built)<li>{{ __('Built') }} {{ $property->year_built }}</li>@endif
                        @if($property->listing_status)<li>{{ __(ucfirst($property->listing_status)) }}</li>@endif
                    </ul>
                    <a href="{{ route('properties.show', $property) }}" class="editorial-text-link">{{ __('Explore property') }} <span aria-hidden="true">↗</span></a>
                </div>
            </article>
        @empty
            <div class="editorial-empty">
                <span class="editorial-kicker mb-3">{{ __('Your portfolio') }}</span>
                <h2>{{ __('Room for your next property.') }}</h2>
                <p class="text-secondary">{{ __('No properties found. Add a property from a lead, or adjust your filters to explore your portfolio.') }}</p>
            </div>
        @endforelse
    </div>