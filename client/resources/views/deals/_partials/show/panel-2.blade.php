<div class="card mb-3">
            <div class="card-header">
                <h3 class="card-title">{{ __('Matched') }} {{ $modeTerms['buyer_label'] ?? __('Buyers') }}</h3>
            </div>
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead>
                        <tr>
                            <th>{{ ($businessMode ?? 'wholesale') === 'realestate' ? __('Client') : __('Buyer') }}</th>
                            <th>{{ __('Score') }}</th>
                            <th>{{ __('Phone') }}</th>
                            <th>{{ __('Status') }}</th>
                            <th>{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($deal->buyerMatches->sortByDesc('match_score') as $match)
                        <tr>
                            <td>
                                <a href="{{ route('buyers.show', $match->buyer) }}">{{ $match->buyer->company_name }}</a>
                                <div class="text-secondary small">{{ $match->buyer->contact_name }}</div>
                            </td>
                            <td>
                                <span class="badge {{ $match->match_score >= 70 ? 'bg-green-lt' : ($match->match_score >= 40 ? 'bg-yellow-lt' : 'bg-red-lt') }}">
                                    {{ $match->match_score }}%
                                </span>
                            </td>
                            <td>{{ $match->buyer->phone ?? '-' }}</td>
                            <td>
                                <span class="badge bg-{{ $match->status === 'interested' ? 'green' : ($match->status === 'contacted' ? 'blue' : ($match->status === 'passed' ? 'red' : 'secondary')) }}-lt">
                                    {{ __(ucfirst($match->status)) }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('buyers.show', $match->buyer) }}" class="btn btn-sm btn-outline-primary">{{ __('View') }}</a>
                                @if(!$match->notified_at)
                                <form method="POST" action="{{ route('deals.notifyBuyer', [$deal, $match]) }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-success">{{ __('Notify') }}</button>
                                </form>
                                @else
                                <span class="badge bg-green-lt">{{ __('Notified') }} {{ $match->notified_at->diffForHumans() }}</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>