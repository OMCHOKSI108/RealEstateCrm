<div class="card mb-3">
            <div class="card-header">
                <h3 class="card-title">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-arrows-exchange me-1" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M7 10h14l-4 -4"/><path d="M17 14h-14l4 4"/></svg>
                    {{ ($businessMode ?? 'wholesale') === 'realestate' ? __('Transactions') : __('Pipeline Deals') }}
                </h3>
                <div class="card-actions">
                    <span class="badge bg-blue-lt">{{ $lead->deals->count() }}</span>
                </div>
            </div>
            <div class="list-group list-group-flush">
                @foreach($lead->deals->sortByDesc('updated_at') as $deal)
                <a href="{{ route('deals.show', $deal) }}" class="list-group-item list-group-item-action">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="fw-bold">{{ $deal->title }}</div>
                            <div class="d-flex gap-2 mt-1">
                                <span class="badge bg-primary-lt">{{ \App\Models\Deal::stageLabel($deal->stage) }}</span>
                                @if($deal->contract_price)
                                <span class="text-secondary small">{{ Fmt::currency($deal->contract_price) }}</span>
                                @endif
                            </div>
                        </div>
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon text-secondary" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><polyline points="9 6 15 12 9 18"/></svg>
                    </div>
                    @if($deal->closing_date)
                    <div class="text-secondary small mt-1">{{ __('Closing') }}: {{ $deal->closing_date->format('M d, Y') }}</div>
                    @endif
                </a>
                @endforeach
            </div>
        </div>