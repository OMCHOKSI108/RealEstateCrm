<div class="card mb-3">
            <div class="card-header">
                <h3 class="card-title">{{ __('Drip Sequences') }}</h3>
            </div>
            <div class="list-group list-group-flush">
                @foreach($lead->sequenceEnrollments as $enrollment)
                @php
                    $sequence = $enrollment->sequence;
                    $steps = $sequence ? $sequence->steps : collect();
                    $currentStep = $enrollment->current_step;
                    $totalSteps = $steps->count();
                    $nextStep = $steps->where('order', $currentStep + 1)->first();
                    $statusColors = [
                        'active' => 'bg-green-lt',
                        'completed' => 'bg-blue-lt',
                        'paused' => 'bg-yellow-lt',
                        'cancelled' => 'bg-red-lt',
                    ];
                @endphp
                <div class="list-group-item">
                    <div class="d-flex justify-content-between align-items-start mb-1">
                        <div>
                            <strong>{{ $sequence->name ?? __('Unknown') }}</strong>
                            <span class="badge {{ $statusColors[$enrollment->status] ?? 'bg-secondary-lt' }} ms-1">{{ __(ucfirst($enrollment->status)) }}</span>
                        </div>
                        <small class="text-secondary">{{ $currentStep }}/{{ $totalSteps }}</small>
                    </div>
                    <!-- Progress bar -->
                    <div class="progress progress-sm mb-2">
                        <div class="progress-bar bg-primary" style="width: {{ $totalSteps > 0 ? round(($currentStep / $totalSteps) * 100) : 0 }}%"></div>
                    </div>
                    <!-- Upcoming step preview -->
                    @if($enrollment->status === 'active' && $nextStep)
                    <div class="small text-secondary">
                        <strong>{{ __('Next') }}:</strong> <span class="badge bg-blue-lt">{{ __(ucwords(str_replace('_', ' ', $nextStep->action_type))) }}</span>
                        {{ __('in :count day', ['count' => $nextStep->delay_days]) }}{{ $nextStep->delay_days != 1 ? 's' : '' }}
                        @if($nextStep->message_template)
                        <div class="mt-1 text-muted" style="font-size: 0.8em;">{{ Str::limit($nextStep->message_template, 120) }}</div>
                        @endif
                    </div>
                    @elseif($enrollment->status === 'completed')
                    <div class="small text-success">{{ __('All steps completed') }}</div>
                    @endif
                    <!-- Step timeline -->
                    <div class="mt-2">
                        @foreach($steps as $step)
                        @php
                            $isDone = $step->order <= $currentStep;
                            $isCurrent = $step->order == $currentStep + 1;
                        @endphp
                        <span class="badge {{ $isDone ? 'bg-green-lt' : ($isCurrent ? 'bg-yellow-lt' : 'bg-secondary-lt') }} me-1 mb-1" title="{{ __('Step') }} {{ $step->order }}: {{ __(ucwords(str_replace('_', ' ', $step->action_type))) }}{{ $step->message_template ? ' - ' . Str::limit($step->message_template, 60) : '' }}">
                            {{ $step->order }}
                        </span>
                        @endforeach
                    </div>
                </div>
                @endforeach
            </div>
        </div>