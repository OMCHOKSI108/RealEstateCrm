<div class="card mb-3">
    <div class="card-header">
        <h3 class="card-title">{{ __('Comparable Sales') }}</h3>
    </div>
    @if($comps->isNotEmpty())
    <div class="table-responsive">
        <table class="table table-vcenter card-table table-sm">
            <thead>
                <tr>
                    <th>{{ __('Address') }}</th>
                    <th>{{ __('Sale Price') }}</th>
                    <th>{{ __('Date') }}</th>
                    <th>{{ __('Sqft') }}</th>
                    <th>{{ __('Bed/Bath') }}</th>
                    <th>{{ __('Distance') }}</th>
                    <th>{{ __('Condition') }}</th>
                    <th>{{ __('Adjustments') }}</th>
                    <th>{{ __('Adj. Price') }}</th>
                    <th class="w-1"></th>
                </tr>
            </thead>
            <tbody>
                @foreach($comps as $comp)
                <tr>
                    <td>{{ $comp->address }}</td>
                    <td>{{ Fmt::currency($comp->sale_price) }}</td>
                    <td>{{ $comp->sale_date->format('M d, Y') }}</td>
                    <td>{{ $comp->sqft ? number_format($comp->sqft) : '-' }}</td>
                    <td>{{ $comp->beds ?? '-' }}/{{ $comp->baths ?? '-' }}</td>
                    <td>{{ $comp->distance_miles ? $comp->distance_miles . ' mi' : '-' }}</td>
                    <td>
                        @if($comp->condition)
                            <span class="badge bg-azure-lt">{{ __(ucfirst($comp->condition)) }}</span>
                        @else
                            -
                        @endif
                    </td>
                    <td>
                        @if($comp->adjustments && count($comp->adjustments) > 0)
                            @php $adjTotal = array_sum(array_values($comp->adjustments)); @endphp
                            <span class="badge {{ $adjTotal >= 0 ? 'bg-green-lt' : 'bg-red-lt' }}" data-bs-toggle="tooltip" data-bs-html="true" title="@foreach($comp->adjustments as $reason => $amount){{ $reason }}: {{ Fmt::currency($amount) }}<br>@endforeach">
                                {{ $adjTotal >= 0 ? '+' : '' }}{{ Fmt::currency($adjTotal, 0) }}
                            </span>
                        @else
                            <span class="text-secondary">-</span>
                        @endif
                    </td>
                    <td class="fw-bold">{{ Fmt::currency($comp->adjusted_price) }}</td>
                    <td>
                        <div class="d-flex gap-1">
                            <button type="button" class="btn btn-ghost-primary btn-sm btn-edit-comp" data-comp-id="{{ $comp->id }}" data-comp='@json($comp)' title="{{ __('Edit') }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 20h4l10.5 -10.5a1.5 1.5 0 0 0 -4 -4l-10.5 10.5v4"/><line x1="13.5" y1="6.5" x2="17.5" y2="10.5"/></svg>
                            </button>
                            <form action="{{ url('/comps/' . $comp->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-ghost-danger btn-sm" onclick="return confirm('{{ __('Delete this comp?') }}')" title="{{ __('Delete') }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><line x1="4" y1="7" x2="20" y2="7"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/><path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"/><path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"/></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <div class="card-body text-center text-secondary">
        {{ __('No comparable sales yet.') }}
    </div>
    @endif
</div>