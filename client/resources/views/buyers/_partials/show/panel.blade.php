<div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-arrows-exchange me-1" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M7 10h14l-4 -4"/><path d="M17 14h-14l4 4"/></svg>
                    {{ $modeTerms['deal_label'] ?? __('Deal') }} {{ __('Matches') }}
                </h3>
                @if($buyer->dealMatches->count())
                <div class="card-actions">
                    <span class="badge bg-blue-lt">{{ $buyer->dealMatches->count() }}</span>
                </div>
                @endif
            </div>
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead>
                        <tr>
                            <th>{{ $modeTerms['deal_label'] ?? __('Deal') }}</th>
                            <th>{{ __('Stage') }}</th>
                            <th>{{ __('Match') }}</th>
                            <th>{{ __('Status') }}</th>
                            <th>{{ __('Notified') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($buyer->dealMatches->sortByDesc('match_score') as $match)
                        <tr>
                            <td>
                                <a href="{{ route('deals.show', $match->deal_id) }}" class="fw-bold">{{ $match->deal->title ?? __('Deal') . ' #' . $match->deal_id }}</a>
                                @if($match->deal && $match->deal->lead)
                                <div class="text-secondary small">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-inline" width="12" height="12" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="12" cy="7" r="4"/><path d="M6 21v-2a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v2"/></svg>
                                    <a href="{{ route('leads.show', $match->deal->lead) }}" class="text-reset">{{ $match->deal->lead->full_name }}</a>
                                </div>
                                @endif
                                @if($match->deal && $match->deal->contract_price)
                                <div class="text-secondary small">{{ Fmt::currency($match->deal->contract_price) }}</div>
                                @endif
                            </td>
                            <td>
                                @if($match->deal)
                                <span class="badge bg-primary-lt">{{ \App\Models\Deal::stageLabel($match->deal->stage) }}</span>
                                @else
                                -
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $match->match_score >= 70 ? 'bg-green-lt' : ($match->match_score >= 40 ? 'bg-yellow-lt' : 'bg-red-lt') }}">{{ $match->match_score }}%</span>
                            </td>
                            <td>
                                @if($match->response)
                                    <span class="badge {{ $match->response === 'interested' ? 'bg-green-lt' : 'bg-red-lt' }}">{{ __(ucfirst($match->response)) }}</span>
                                @elseif($match->notified_at)
                                    <span class="badge bg-blue-lt">{{ __('Contacted') }}</span>
                                @else
                                    <span class="text-secondary">{{ __('Pending') }}</span>
                                @endif
                            </td>
                            <td class="text-secondary">{{ $match->notified_at ? $match->notified_at->diffForHumans() : '-' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-secondary">{{ __('No deal matches found.') }}</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>