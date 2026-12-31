<div class="card mb-3" id="activity-section">
            <div class="card-header">
                <h3 class="card-title">{{ __('Activity Log') }}</h3>
            </div>
            <div class="card-body">
                <!-- Log Activity Form -->
                <form action="{{ route('deals.activities.store', $deal) }}" method="POST" class="mb-3">
                    @csrf
                    <div class="row g-2">
                        <div class="col-auto">
                            <select name="type" class="form-select form-select-sm" required>
                                <option value="note">{{ __('Note') }}</option>
                                <option value="call">{{ __('Call') }}</option>
                                <option value="email">{{ __('Email') }}</option>
                                <option value="meeting">{{ __('Meeting') }}</option>
                            </select>
                        </div>
                        <div class="col-auto">
                            <input type="text" name="subject" class="form-control form-control-sm" placeholder="{{ __('Subject (optional)') }}">
                        </div>
                        <div class="col">
                            <input type="text" name="body" class="form-control form-control-sm" placeholder="{{ __('Notes...') }}">
                        </div>
                        <div class="col-auto">
                            <button type="submit" class="btn btn-sm btn-primary">{{ __('Log') }}</button>
                        </div>
                    </div>
                </form>

                @if($deal->activities->count())
                <div class="list-group list-group-flush">
                    @foreach($deal->activities->sortByDesc('logged_at') as $activity)
                    <div class="list-group-item px-0">
                        <div class="row align-items-center">
                            <div class="col-auto">
                                @php
                                    $actColors = ['call'=>'bg-green-lt','sms'=>'bg-blue-lt','email'=>'bg-yellow-lt','note'=>'bg-secondary-lt','meeting'=>'bg-purple-lt','stage_change'=>'bg-cyan-lt'];
                                @endphp
                                <span class="avatar avatar-sm {{ $actColors[$activity->type] ?? 'bg-secondary-lt' }}">
                                    {{ strtoupper(substr($activity->type, 0, 1)) }}
                                </span>
                            </div>
                            <div class="col">
                                <div class="text-truncate">
                                    <strong>{{ __(ucwords(str_replace('_', ' ', $activity->type))) }}</strong>
                                    @if($activity->subject) - {{ $activity->subject }} @endif
                                </div>
                                @if($activity->body)
                                <div class="text-secondary small">{{ $activity->body }}</div>
                                @endif
                                <div class="text-secondary small">
                                    {{ $activity->agent->name ?? '' }} &middot; {{ $activity->logged_at ? $activity->logged_at->diffForHumans() : $activity->created_at->diffForHumans() }}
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