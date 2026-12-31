<div class="row">
    <div class="col-md-8">
        <div class="card mb-3">
            <div class="card-header">
                <h3 class="card-title">{{ __('Property Details') }}</h3>
            </div>
            <div class="card-body">
                <div class="datagrid">
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('Address') }}</div>
                        <div class="datagrid-content">{{ $property->full_address }}</div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('Type') }}</div>
                        <div class="datagrid-content">{{ __(ucwords(str_replace('_', ' ', $property->property_type))) }}</div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('Bedrooms') }}</div>
                        <div class="datagrid-content">{{ $property->bedrooms ?? '-' }}</div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('Bathrooms') }}</div>
                        <div class="datagrid-content">{{ $property->bathrooms ?? '-' }}</div>
                    </div>
                    @if($property->square_footage)
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('Square Footage') }}</div>
                        <div class="datagrid-content">{{ Fmt::area($property->square_footage) }}</div>
                    </div>
                    @endif
                    @if($property->lot_size)
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('Lot Size') }}</div>
                        <div class="datagrid-content">{{ number_format($property->lot_size, 2) }} {{ __('acres') }}</div>
                    </div>
                    @endif
                    @if($property->year_built)
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('Year Built') }}</div>
                        <div class="datagrid-content">{{ $property->year_built }}</div>
                    </div>
                    @endif
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ ($businessMode ?? 'wholesale') === 'realestate' ? __('Contact') : __('Lead') }}</div>
                        <div class="datagrid-content">
                            <a href="{{ route('leads.show', $property->lead_id) }}">{{ $property->lead->full_name }}</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-header">
                <h3 class="card-title">{{ __('Financial Summary') }}</h3>
            </div>
            <div class="card-body">
                @if($businessMode === 'wholesale')
                <div class="mb-2">
                    <span class="text-secondary">{{ __('Estimated Value:') }}</span>
                    <strong>{{ Fmt::currency($property->estimated_value) }}</strong>
                </div>
                <div class="mb-2">
                    <span class="text-secondary">{{ __('Repair Estimate:') }}</span>
                    <strong>{{ Fmt::currency($property->repair_estimate) }}</strong>
                </div>
                <div class="mb-2">
                    <span class="text-secondary">{{ __('After Repair Value:') }}</span>
                    <strong>{{ Fmt::currency($property->after_repair_value) }}</strong>
                </div>
                <div class="mb-2">
                    <span class="text-secondary">{{ __('Asking Price:') }}</span>
                    <strong>{{ Fmt::currency($property->asking_price) }}</strong>
                </div>
                <div class="mb-2">
                    <span class="text-secondary">{{ __('Our Offer:') }}</span>
                    <strong>{{ Fmt::currency($property->our_offer) }}</strong>
                </div>
                <hr>
                <div class="mb-2">
                    <span class="text-secondary">{{ __('Assignment Fee:') }}</span>
                    @if($property->assignment_fee !== null)
                        <strong class="{{ $property->assignment_fee >= 0 ? 'text-green' : 'text-red' }}">
                            {{ Fmt::currency($property->assignment_fee) }}
                        </strong>
                    @else
                        <strong>-</strong>
                    @endif
                </div>
                @else
                <div class="mb-2">
                    <span class="text-secondary">{{ __('List Price:') }}</span>
                    <strong>{{ Fmt::currency($property->list_price) }}</strong>
                </div>
                <div class="mb-2">
                    <span class="text-secondary">{{ __('Listing Status:') }}</span>
                    @if($property->listing_status)
                        @php $listingStatusColors = ['active' => 'bg-green-lt', 'pending' => 'bg-yellow-lt', 'sold' => 'bg-purple-lt', 'withdrawn' => 'bg-red-lt', 'expired' => 'bg-secondary-lt']; @endphp
                        <span class="badge {{ $listingStatusColors[$property->listing_status] ?? 'bg-blue-lt' }}">{{ __(ucfirst($property->listing_status)) }}</span>
                    @else
                        <strong>-</strong>
                    @endif
                </div>
                <div class="mb-2">
                    <span class="text-secondary">{{ __('Listed At:') }}</span>
                    <strong>{{ $property->listed_at ? $property->listed_at->format('M d, Y') : '-' }}</strong>
                </div>
                <div class="mb-2">
                    <span class="text-secondary">{{ __('Sold At:') }}</span>
                    <strong>{{ $property->sold_at ? $property->sold_at->format('M d, Y') : '-' }}</strong>
                </div>
                <div class="mb-2">
                    <span class="text-secondary">{{ __('Sold Price:') }}</span>
                    <strong>{{ $property->sold_price ? Fmt::currency($property->sold_price) : '-' }}</strong>
                </div>
                <div class="mb-2">
                    <span class="text-secondary">{{ __('Estimated Value:') }}</span>
                    <strong>{{ Fmt::currency($property->estimated_value) }}</strong>
                </div>
                @endif
                @if(auth()->user()->tenant->ai_enabled)
                <hr>
                <div class="d-grid gap-2">
                    <button type="button" class="btn btn-outline-purple btn-sm" id="ai-offer-strategy-btn">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-sparkles" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M16 18a2 2 0 0 1 2 2a2 2 0 0 1 2 -2a2 2 0 0 1 -2 -2a2 2 0 0 1 -2 2zm0 -12a2 2 0 0 1 2 2a2 2 0 0 1 2 -2a2 2 0 0 1 -2 -2a2 2 0 0 1 -2 2zm-7 12a6 6 0 0 1 6 -6a6 6 0 0 1 -6 -6a6 6 0 0 1 -6 6a6 6 0 0 1 6 6z"/></svg>
                        {{ __($businessMode === 'realestate' ? 'AI Pricing Strategy' : 'AI Offer Strategy') }}
                    </button>
                    <button type="button" class="btn btn-outline-purple btn-sm" id="ai-property-desc-btn">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-sparkles" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M16 18a2 2 0 0 1 2 2a2 2 0 0 1 2 -2a2 2 0 0 1 -2 -2a2 2 0 0 1 -2 2zm0 -12a2 2 0 0 1 2 2a2 2 0 0 1 2 -2a2 2 0 0 1 -2 -2a2 2 0 0 1 -2 2zm-7 12a6 6 0 0 1 6 -6a6 6 0 0 1 -6 -6a6 6 0 0 1 -6 6a6 6 0 0 1 6 6z"/></svg>
                        {{ __('AI Property Description') }}
                    </button>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>