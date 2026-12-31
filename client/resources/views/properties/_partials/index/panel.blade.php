<div class="table-responsive">
        <table class="table table-vcenter card-table">
            <thead>
                <tr>
                    <th>{{ __('Address') }}</th>
                    <th>{{ __('Lead') }}</th>
                    <th>{{ __('Type') }}</th>
                    @if(($businessMode ?? 'wholesale') === 'wholesale')
                    <th>{{ __('Est. Value') }}</th>
                    <th>{{ __('Repair Est.') }}</th>
                    <th>{{ __('ARV') }}</th>
                    <th>{{ __('Our Offer') }}</th>
                    <th>{{ __('Assignment Fee') }}</th>
                    <th>{{ __('Distress Markers') }}</th>
                    @else
                    <th>{{ __('List Price') }}</th>
                    <th>{{ __('Status') }}</th>
                    <th>{{ __('Beds') }}</th>
                    <th>{{ __('Baths') }}</th>
                    <th>{{ __('Sq Ft') }}</th>
                    <th>{{ __('Year Built') }}</th>
                    @endif
                    <th class="w-1"></th>
                </tr>
            </thead>
            <tbody>
                @forelse($properties as $property)
                <tr>
                    <td class="crm-property-title">{{ $property->full_address }}</td>
                    <td>
                        <a href="{{ route('leads.show', $property->lead_id) }}">{{ $property->lead->full_name ?? '-' }}</a>
                    </td>
                    <td>{{ __(ucwords(str_replace('_', ' ', $property->property_type))) }}</td>
                    @if(($businessMode ?? 'wholesale') === 'wholesale')
                    <td>{{ Fmt::currency($property->estimated_value) }}</td>
                    <td>{{ Fmt::currency($property->repair_estimate) }}</td>
                    <td>{{ Fmt::currency($property->after_repair_value) }}</td>
                    <td>{{ Fmt::currency($property->our_offer) }}</td>
                    <td>
                        @if($property->assignment_fee !== null)
                            <span class="{{ $property->assignment_fee >= 0 ? 'text-green' : 'text-red' }}">
                                {{ Fmt::currency($property->assignment_fee) }}
                            </span>
                        @else
                            -
                        @endif
                    </td>
                    <td>
                        @if($property->distress_markers && count($property->distress_markers))
                            @foreach($property->distress_markers as $marker)
                                <span class="badge bg-red-lt me-1 mb-1">{{ __(ucwords(str_replace('_', ' ', $marker))) }}</span>
                            @endforeach
                        @else
                            <span class="text-secondary">-</span>
                        @endif
                    </td>
                    @else
                    <td>{{ Fmt::currency($property->list_price) }}</td>
                    <td>
                        @if($property->listing_status)
                            @php
                                $statusColors = ['active' => 'bg-green-lt', 'pending' => 'bg-yellow-lt', 'sold' => 'bg-blue-lt', 'withdrawn' => 'bg-secondary-lt', 'expired' => 'bg-red-lt'];
                            @endphp
                            <span class="badge {{ $statusColors[$property->listing_status] ?? 'bg-secondary-lt' }}">{{ __(ucfirst($property->listing_status)) }}</span>
                        @else
                            <span class="text-secondary">-</span>
                        @endif
                    </td>
                    <td>{{ $property->bedrooms ?? '-' }}</td>
                    <td>{{ $property->bathrooms ?? '-' }}</td>
                    <td>{{ $property->square_footage ? number_format($property->square_footage) : '-' }}</td>
                    <td>{{ $property->year_built ?? '-' }}</td>
                    @endif
                    <td>
                        <a href="{{ route('properties.show', $property) }}" class="btn btn-ghost-secondary btn-sm">{{ __('View') }}</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="10" class="text-center text-secondary py-4">
                        <p class="mb-1">{{ __('No properties found.') }}</p>
                        <small>{{ __('Try adjusting your filters or check back later as new properties are added.') }}</small>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>