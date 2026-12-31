<div class="card mb-3">
            <div class="card-header">
                <h3 class="card-title">{{ __('Log Activity') }}</h3>
                <div class="card-actions">
                    <a class="btn btn-ghost-secondary btn-sm" data-bs-toggle="collapse" href="#section-log-activity" aria-expanded="true" aria-label="{{ __('Toggle section') }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><polyline points="6 9 12 15 18 9"/></svg>
                    </a>
                </div>
            </div>
            <div class="card-body collapse show" id="section-log-activity">
                {{-- Quick-log buttons --}}
                @unless($lead->do_not_contact)
                <div class="d-flex gap-2 mb-3 flex-wrap">
                    <button type="button" class="btn btn-sm btn-outline-green quick-log-btn" data-type="call">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 4h4l2 5l-2.5 1.5a11 11 0 0 0 5 5l1.5 -2.5l5 2v4a2 2 0 0 1 -2 2a16 16 0 0 1 -15 -15a2 2 0 0 1 2 -2"/></svg>
                        {{ __('Log Call') }}
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-yellow quick-log-btn" data-type="email">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><rect x="3" y="5" width="18" height="14" rx="2"/><polyline points="3 7 12 13 21 7"/></svg>
                        {{ __('Log Email') }}
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-secondary quick-log-btn" data-type="note">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><line x1="13" y1="20" x2="20" y2="13"/><path d="M13 20v-6a1 1 0 0 1 1 -1h6v-7a2 2 0 0 0 -2 -2h-12a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h7"/></svg>
                        {{ __('Add Note') }}
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-purple quick-log-btn" data-type="meeting">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="9" cy="7" r="4"/><path d="M3 21v-2a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v2"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/><path d="M21 21v-2a4 4 0 0 0 -3 -3.85"/></svg>
                        {{ __('Log Meeting') }}
                    </button>
                </div>
                @endunless
                @if($lead->do_not_contact)
                <div class="alert alert-danger mb-3">
                    <div class="d-flex align-items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="12" cy="12" r="9"/><line x1="5.7" y1="5.7" x2="18.3" y2="18.3"/></svg>
                        <div>
                            <strong>{{ __('This lead is on the Do Not Contact list.') }}</strong> {{ __('Outreach activities are blocked.') }}
                        </div>
                    </div>
                </div>
                @endif
                <form action="{{ route('leads.activities.store', $lead) }}" method="POST">
                    @csrf
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <select name="type" class="form-select" required id="activity-type-select">
                                @php $outreach = \App\Services\CustomFieldService::$outreachActivityTypes; @endphp
                                @foreach(\App\Services\CustomFieldService::getOptions('activity_type') as $val => $label)
                                    @if($lead->do_not_contact && in_array($val, $outreach))
                                        @continue
                                    @endif
                                    <option value="{{ $val }}" {{ $lead->do_not_contact && $val === 'note' ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-8">
                            <input type="text" name="subject" class="form-control" placeholder="{{ __('Subject (optional)') }}">
                        </div>
                    </div>
                    <div class="mb-3">
                        <textarea name="body" class="form-control" rows="2" placeholder="{{ __('Notes...') }}"></textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-sm">{{ __('Log Activity') }}</button>
                        @if(auth()->user()->tenant->ai_enabled)
                        <button type="button" class="btn btn-outline-purple btn-sm" id="ai-draft-btn" title="{{ __('AI Draft Follow-Up') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-sparkles" width="18" height="18" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M16 18a2 2 0 0 1 2 2a2 2 0 0 1 2 -2a2 2 0 0 1 -2 -2a2 2 0 0 1 -2 2zm0 -12a2 2 0 0 1 2 2a2 2 0 0 1 2 -2a2 2 0 0 1 -2 -2a2 2 0 0 1 -2 2zm-7 12a6 6 0 0 1 6 -6a6 6 0 0 1 -6 -6a6 6 0 0 1 -6 6a6 6 0 0 1 6 6z"/></svg>
                            {{ __('AI Draft') }}
                        </button>
                        @endif
                    </div>
                </form>
            </div>
        </div>