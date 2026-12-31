<div class="col-md-4">
        {{-- Property Quick View --}}
        @if($openHouse->property)
        <div class="card mb-3">
            <div class="card-header">
                <h3 class="card-title">{{ __('Property') }}</h3>
            </div>
            <div class="card-body">
                <div class="mb-2">
                    <strong>{{ $openHouse->property->address }}</strong>
                    <div class="text-muted">{{ $openHouse->property->city }}, {{ $openHouse->property->state }} {{ $openHouse->property->zip_code }}</div>
                </div>
                @if($openHouse->property->list_price)
                <div class="mb-2">
                    <span class="text-muted">{{ __('List Price') }}:</span>
                    <strong>{{ Fmt::currency($openHouse->property->list_price) }}</strong>
                </div>
                @endif
                @if($openHouse->property->bedrooms || $openHouse->property->bathrooms)
                <div class="mb-2">
                    @if($openHouse->property->bedrooms)<span>{{ $openHouse->property->bedrooms }} {{ __('beds') }}</span>@endif
                    @if($openHouse->property->bedrooms && $openHouse->property->bathrooms) / @endif
                    @if($openHouse->property->bathrooms)<span>{{ $openHouse->property->bathrooms }} {{ __('baths') }}</span>@endif
                </div>
                @endif
                @if($openHouse->property->square_footage)
                <div class="mb-2">{{ Fmt::area($openHouse->property->square_footage) }}</div>
                @endif
                <a href="{{ route('properties.show', $openHouse->property) }}" class="btn btn-sm btn-outline-primary w-100">{{ __('View Property') }}</a>
            </div>
        </div>
        @endif
    </div>