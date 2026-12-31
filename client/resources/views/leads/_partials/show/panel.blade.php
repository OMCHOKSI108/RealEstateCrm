<div class="card mb-3">
            <div class="card-header">
                <h3 class="card-title">{{ __('Assignment History') }}</h3>
            </div>
            <div class="list-group list-group-flush">
                @foreach($assignmentHistory as $entry)
                <div class="list-group-item">
                    <div class="d-flex align-items-center">
                        <span class="avatar avatar-sm me-2 {{ $entry->type === 'claim_success' ? 'bg-green-lt' : ($entry->type === 'claim_attempt' ? 'bg-yellow-lt' : 'bg-blue-lt') }}">
                            @if($entry->type === 'claim_success')
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 12l5 5l10 -10"/></svg>
                            @elseif($entry->type === 'claim_attempt')
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                            @else
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="12" cy="7" r="4"/><path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"/></svg>
                            @endif
                        </span>
                        <div>
                            <div class="small">
                                @if($entry->type === 'assignment')
                                    {{ __('Assigned to :agent by :by', ['agent' => $entry->new_agent, 'by' => $entry->performed_by]) }}
                                @else
                                    {{ $entry->action }} — {{ $entry->new_agent }}
                                @endif
                            </div>
                            <div class="text-secondary" style="font-size: 0.75rem;">{{ $entry->timestamp->diffForHumans() }}</div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>