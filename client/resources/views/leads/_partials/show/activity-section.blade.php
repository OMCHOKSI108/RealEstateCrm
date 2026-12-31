<div class="card mb-3" id="activity-section">
            <div class="card-header">
                <h3 class="card-title">{{ __('Activity Log') }}</h3>
                <div class="card-actions">
                    <a class="btn btn-ghost-secondary btn-sm" data-bs-toggle="collapse" href="#section-timeline" aria-expanded="true" aria-label="{{ __('Toggle section') }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><polyline points="6 9 12 15 18 9"/></svg>
                    </a>
                </div>
            </div>
            <div class="card-body collapse show" id="section-timeline">
                @if($lead->activities->count())
                <div class="list-group list-group-flush">
                    @foreach($lead->activities->sortByDesc('logged_at') as $activity)
                    <div class="list-group-item" id="activity-{{ $activity->id }}">
                        <div class="row align-items-center">
                            <div class="col-auto">
                                @php
                                    $icons = [
                                        'call' => '<svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-phone" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 4h4l2 5l-2.5 1.5a11 11 0 0 0 5 5l1.5 -2.5l5 2v4a2 2 0 0 1 -2 2a16 16 0 0 1 -15 -15a2 2 0 0 1 2 -2"/></svg>',
                                        'sms' => '<svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-message" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 21v-13a3 3 0 0 1 3 -3h10a3 3 0 0 1 3 3v6a3 3 0 0 1 -3 3h-9l-4 4"/><line x1="8" y1="9" x2="16" y2="9"/><line x1="8" y1="13" x2="14" y2="13"/></svg>',
                                        'email' => '<svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-mail" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><rect x="3" y="5" width="18" height="14" rx="2"/><polyline points="3 7 12 13 21 7"/></svg>',
                                        'voicemail' => '<svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-phone-incoming" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 4h4l2 5l-2.5 1.5a11 11 0 0 0 5 5l1.5 -2.5l5 2v4a2 2 0 0 1 -2 2a16 16 0 0 1 -15 -15a2 2 0 0 1 2 -2"/><path d="M15 9l5 -5"/><path d="M15 5l0 4l4 0"/></svg>',
                                        'direct_mail' => '<svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-mailbox" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 21v-6.5a3.5 3.5 0 0 0 -7 0v6.5h18v-6a4 4 0 0 0 -4 -4h-10.5"/><path d="M12 11v-8h4l2 2l-2 2h-4"/><path d="M6 15h1"/></svg>',
                                        'note' => '<svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-note" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><line x1="13" y1="20" x2="20" y2="13"/><path d="M13 20v-6a1 1 0 0 1 1 -1h6v-7a2 2 0 0 0 -2 -2h-12a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h7"/></svg>',
                                        'meeting' => '<svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-users" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="9" cy="7" r="4"/><path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/><path d="M21 21v-2a4 4 0 0 0 -3 -3.85"/></svg>',
                                        'stage_change' => '<svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-arrow-right" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><line x1="5" y1="12" x2="19" y2="12"/><line x1="13" y1="18" x2="19" y2="12"/><line x1="13" y1="6" x2="19" y2="12"/></svg>',
                                    ];
                                    $colors = [
                                        'call' => 'bg-green-lt',
                                        'sms' => 'bg-blue-lt',
                                        'email' => 'bg-yellow-lt',
                                        'voicemail' => 'bg-orange-lt',
                                        'direct_mail' => 'bg-teal-lt',
                                        'note' => 'bg-secondary-lt',
                                        'meeting' => 'bg-purple-lt',
                                        'stage_change' => 'bg-cyan-lt',
                                    ];
                                @endphp
                                <span class="avatar avatar-sm {{ $colors[$activity->type] ?? 'bg-secondary-lt' }}">
                                    {!! $icons[$activity->type] ?? strtoupper(substr($activity->type, 0, 1)) !!}
                                </span>
                            </div>
                            <div class="col">
                                <!-- View mode -->
                                <div class="activity-view" id="activity-view-{{ $activity->id }}">
                                    <div class="text-truncate">
                                        <strong>{{ __(ucwords(str_replace('_', ' ', $activity->type))) }}</strong>
                                        @if($activity->subject) - {{ $activity->subject }} @endif
                                    </div>
                                    @if($activity->body)
                                    <div class="text-secondary" style="white-space:pre-line;font-size:13px;">{{ $activity->body }}</div>
                                    @endif
                                    <div class="text-secondary small">
                                        {{ $activity->agent->name ?? '' }} &middot; {{ $activity->logged_at ? $activity->logged_at->diffForHumans() : $activity->created_at->diffForHumans() }}
                                    </div>
                                </div>
                                <!-- Edit mode (hidden by default) -->
                                <div class="activity-edit" id="activity-edit-{{ $activity->id }}" style="display:none;">
                                    <div class="mb-1">
                                        <input type="text" class="form-control form-control-sm" id="activity-subject-{{ $activity->id }}" value="{{ $activity->subject }}" placeholder="{{ __('Subject (optional)') }}">
                                    </div>
                                    <div class="mb-1">
                                        <textarea class="form-control form-control-sm" id="activity-body-{{ $activity->id }}" rows="2" placeholder="{{ __('Notes...') }}">{{ $activity->body }}</textarea>
                                    </div>
                                    <div class="d-flex gap-1">
                                        <button type="button" class="btn btn-sm btn-primary activity-save-btn" data-activity-id="{{ $activity->id }}">{{ __('Save') }}</button>
                                        <button type="button" class="btn btn-sm btn-ghost-secondary activity-cancel-btn" data-activity-id="{{ $activity->id }}">{{ __('Cancel') }}</button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-auto">
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-ghost-secondary btn-icon" data-bs-toggle="dropdown" aria-expanded="false">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="12" cy="12" r="1"/><circle cx="12" cy="19" r="1"/><circle cx="12" cy="5" r="1"/></svg>
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-end">
                                        <button type="button" class="dropdown-item activity-edit-btn" data-activity-id="{{ $activity->id }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon dropdown-item-icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg>
                                            {{ __('Edit') }}
                                        </button>
                                        <button type="button" class="dropdown-item text-danger activity-delete-btn" data-activity-id="{{ $activity->id }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon dropdown-item-icon text-danger" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><line x1="4" y1="7" x2="20" y2="7"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/><path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"/><path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"/></svg>
                                            {{ __('Delete') }}
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <p class="text-secondary">{{ __('No activities logged yet.') }}</p>
                @endif
            </div>
        </div>