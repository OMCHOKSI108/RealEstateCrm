<div class="card">
    <div class="card-header">
        <h3 class="card-title">{{ __('Active Listings') }}</h3>
    </div>

    {{-- Filters --}}
    <div class="card-body border-bottom py-3">
        <form method="GET" action="{{ route('listings.index') }}" class="row g-2 align-items-end">
            <div class="col-md-2">
                <label class="form-label">{{ __('Stage') }}</label>
                <select name="stage" class="form-select form-select-sm">
                    <option value="">{{ __('All Stages') }}</option>
                    @foreach($listingStageLabels as $key => $label)
                        <option value="{{ $key }}" {{ request('stage') === $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            @if(auth()->user()->isAdmin() && $agents->isNotEmpty())
            <div class="col-md-2">
                <label class="form-label">{{ __('Agent') }}</label>
                <select name="agent" class="form-select form-select-sm">
                    <option value="">{{ __('All Agents') }}</option>
                    @foreach($agents as $agent)
                        <option value="{{ $agent->id }}" {{ request('agent') == $agent->id ? 'selected' : '' }}>{{ $agent->name }}</option>
                    @endforeach
                </select>
            </div>
            @endif
            <div class="col-md-3">
                <label class="form-label">{{ __('Search') }}</label>
                <input type="text" name="search" class="form-control form-control-sm" value="{{ request('search') }}" placeholder="{{ __('Address, title...') }}">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-sm btn-primary">{{ __('Filter') }}</button>
                <a href="{{ route('listings.index') }}" class="btn btn-sm btn-outline-secondary">{{ __('Reset') }}</a>
            </div>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-vcenter card-table">
            <thead>
                <tr>
                    <th>{{ __('Property') }}</th>
                    <th>{{ __('List Price') }}</th>
                    <th>{{ __('DOM') }}</th>
                    <th>{{ __('MLS #') }}</th>
                    <th>{{ __('Stage') }}</th>
                    <th>{{ __('Agent') }}</th>
                    <th class="w-1"></th>
                </tr>
            </thead>
            <tbody>
                @forelse($listings as $deal)
                @php $property = $deal->lead?->property; @endphp
                <tr>
                    <td>
                        @if($property)
                            <div class="fw-bold">{{ $property->address }}</div>
                            <div class="text-muted small">{{ $property->city }}, {{ $property->state }} {{ $property->zip_code }}</div>
                            @if($property->bedrooms || $property->bathrooms || $property->square_footage)
                            <div class="text-muted small">
                                @if($property->bedrooms){{ $property->bedrooms }} {{ __('bd') }}@endif
                                @if($property->bathrooms) / {{ $property->bathrooms }} {{ __('ba') }}@endif
                                @if($property->square_footage) / {{ Fmt::area($property->square_footage) }}@endif
                            </div>
                            @endif
                        @else
                            <span class="text-muted">{{ $deal->title }}</span>
                        @endif
                    </td>
                    <td>
                        @if($property && $property->list_price)
                            <strong>{{ Fmt::currency($property->list_price) }}</strong>
                        @elseif($deal->contract_price)
                            <span class="text-muted">{{ Fmt::currency($deal->contract_price) }}</span>
                        @else
                            -
                        @endif
                    </td>
                    <td>
                        @if($deal->days_on_market)
                            <span class="{{ $deal->days_on_market > 60 ? 'text-danger' : ($deal->days_on_market > 30 ? 'text-warning' : '') }}">
                                {{ $deal->days_on_market }} {{ __('days') }}
                            </span>
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ $deal->mls_number ?? '-' }}</td>
                    <td>
                        @php
                            $stageColors = [
                                'listing_agreement' => 'blue',
                                'active_listing' => 'green',
                                'showing' => 'orange',
                                'offer_received' => 'purple',
                            ];
                        @endphp
                        <span class="badge bg-{{ $stageColors[$deal->stage] ?? 'secondary' }}">{{ \App\Models\Deal::stageLabel($deal->stage) }}</span>
                    </td>
                    <td>{{ $deal->agent->name ?? '-' }}</td>
                    <td>
                        <a href="{{ url('/pipeline/' . $deal->id) }}" class="btn btn-sm btn-outline-primary">{{ __('View') }}</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">{{ __('No active listings found.') }}</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($listings->hasPages())
    <div class="card-footer d-flex align-items-center">
        {{ $listings->appends(request()->query())->links('vendor.pagination.tabler') }}
    </div>
    @endif
</div>