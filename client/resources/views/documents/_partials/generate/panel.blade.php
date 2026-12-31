<div class="col-lg-4">
        {{-- Previously Generated Documents --}}
        <div class="card mb-3">
            <div class="card-header">
                <h3 class="card-title">{{ __('Generated Documents') }}</h3>
                <div class="card-actions">
                    <span class="badge bg-secondary-lt">{{ $generatedDocuments->count() }}</span>
                </div>
            </div>
            @if($generatedDocuments->count())
            <div class="list-group list-group-flush">
                @foreach($generatedDocuments as $doc)
                <div class="list-group-item">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <a href="{{ route('documents.show', $doc) }}" class="text-reset fw-medium">{{ $doc->name }}</a>
                            <div class="text-secondary small">
                                @if($doc->template)
                                    <span class="badge bg-secondary-lt">{{ \App\Models\DocumentTemplate::typeLabel($doc->template->type) }}</span>
                                @endif
                                {{ $doc->created_at->diffForHumans() }}
                                @if($doc->user)
                                    &middot; {{ $doc->user->name }}
                                @endif
                            </div>
                        </div>
                        <div class="d-flex gap-1">
                            <a href="{{ route('documents.show', $doc) }}" class="btn btn-sm btn-outline-primary" title="{{ __('View') }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/><path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"/></svg>
                            </a>
                            <form method="POST" action="{{ route('documents.destroy', $doc) }}" class="d-inline" onsubmit="return confirm('{{ __('Delete this document?') }}')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="{{ __('Delete') }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><line x1="4" y1="7" x2="20" y2="7"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/><path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"/><path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"/></svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="card-body">
                <p class="text-secondary mb-0">{{ __('No documents generated for this deal yet.') }}</p>
            </div>
            @endif
        </div>

        {{-- Deal Data Summary --}}
        <div class="card mb-3">
            <div class="card-header">
                <h3 class="card-title">{{ __('Data Used in Merge') }}</h3>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <h4 class="text-secondary mb-1">{{ __('Seller') }}</h4>
                    @if($deal->lead)
                        <div>{{ $deal->lead->full_name }}</div>
                        <div class="text-secondary small">{{ $deal->lead->phone }} {{ $deal->lead->email ? '| ' . $deal->lead->email : '' }}</div>
                    @else
                        <span class="text-warning">{{ __('No lead attached') }}</span>
                    @endif
                </div>
                <div class="mb-3">
                    <h4 class="text-secondary mb-1">{{ __('Property') }}</h4>
                    @if($deal->lead && $deal->lead->property)
                        <div>{{ $deal->lead->property->full_address }}</div>
                    @else
                        <span class="text-warning">{{ __('No property data') }}</span>
                    @endif
                </div>
                <div class="mb-3">
                    <h4 class="text-secondary mb-1">{{ __('Buyer (Top Match)') }}</h4>
                    @php $topBuyer = $deal->buyerMatches->sortByDesc('match_score')->first(); @endphp
                    @if($topBuyer && $topBuyer->buyer)
                        <div>{{ $topBuyer->buyer->first_name }} {{ $topBuyer->buyer->last_name }}</div>
                        <div class="text-secondary small">{{ $topBuyer->buyer->company }}</div>
                    @else
                        <span class="text-warning">{{ __('No buyer matched') }}</span>
                    @endif
                </div>
                <div>
                    <h4 class="text-secondary mb-1">{{ __('Financials') }}</h4>
                    <div class="text-secondary small">
                        {{ __('Contract Price:') }} {{ Fmt::currency($deal->contract_price) }}<br>
                        @if(($businessMode ?? 'wholesale') === 'realestate')
                            {{ __('Commission:') }} {{ Fmt::currency($deal->total_commission) }}<br>
                        @else
                            {{ __('Assignment Fee:') }} {{ Fmt::currency($deal->assignment_fee) }}<br>
                        @endif
                        {{ __('Earnest Money:') }} {{ Fmt::currency($deal->earnest_money) }}
                    </div>
                </div>
            </div>
        </div>
    </div>