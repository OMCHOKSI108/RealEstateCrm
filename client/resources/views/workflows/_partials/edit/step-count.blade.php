<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            {{ __('Steps') }}
            <span class="badge bg-secondary-lt ms-2" id="step-count">{{ $workflow->steps->count() }}</span>
        </h3>
        <div class="card-actions">
            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#add-step-modal">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                {{ __('Add Step') }}
            </button>
        </div>
    </div>
    <div class="card-body">
        @if($workflow->steps->isEmpty())
        <div class="text-center text-secondary py-4" id="empty-steps">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-lg text-muted mb-2" width="40" height="40" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 3l0 18"/><path d="M18 9l-6 -6l-6 6"/></svg>
            <p class="mb-2">{{ __('No steps added yet.') }}</p>
            <p class="text-muted">{{ __('Add actions, conditions, and delays to build your automation flow.') }}</p>
            <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#add-step-modal">{{ __('Add First Step') }}</button>
        </div>
        @endif

        <div class="wf-step-list" id="step-list">
            @foreach($workflow->steps as $index => $step)
            <div class="wf-step-card card mb-0" draggable="true" data-step-id="{{ $step->id }}" data-position="{{ $step->position }}">
                <div class="card-body py-2 px-3">
                    <span class="wf-step-number {{ $step->type }}">{{ $step->position }}</span>
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <span class="me-2">
                                @if($step->type === 'action')
                                    <svg xmlns="http://www.w3.org/2000/svg" class="wf-type-icon text-primary" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M13 3l0 7l6 0l-8 11l0 -7l-6 0l8 -11"/></svg>
                                @elseif($step->type === 'condition')
                                    <svg xmlns="http://www.w3.org/2000/svg" class="wf-type-icon text-warning" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M7 18m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"/><path d="M7 6m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"/><path d="M17 6m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"/><path d="M7 8l0 8"/><path d="M9 18h6a2 2 0 0 0 2 -2v-5"/><path d="M14 14l3 -3l3 3"/></svg>
                                @else
                                    <svg xmlns="http://www.w3.org/2000/svg" class="wf-type-icon text-info" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 15"/></svg>
                                @endif
                            </span>
                            <div>
                                <span class="badge bg-{{ $step->type === 'action' ? 'primary' : ($step->type === 'condition' ? 'warning' : 'info') }}-lt me-2">{{ __(ucfirst($step->type)) }}</span>
                                <span class="text-secondary">{{ $step->summary }}</span>
                                @if($step->type === 'condition')
                                <div class="wf-condition-branches">
                                    <span class="badge bg-green-lt">{{ __('Yes') }}: {{ $step->next_step_id ? __('Step :n', ['n' => optional($step->nextStep)->position ?? '?']) : __('Continue') }}</span>
                                    <span class="badge bg-red-lt">{{ __('No') }}: {{ $step->alt_step_id ? __('Step :n', ['n' => optional($step->altStep)->position ?? '?']) : __('Skip') }}</span>
                                </div>
                                @endif
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-1">
                            <button type="button" class="btn btn-ghost-secondary btn-icon btn-sm edit-step-btn" data-step='@json($step)' title="{{ __('Edit') }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 20h4l10.5 -10.5a1.5 1.5 0 0 0 -4 -4l-10.5 10.5v4"/><line x1="13.5" y1="6.5" x2="17.5" y2="10.5"/></svg>
                            </button>
                            <button type="button" class="btn btn-ghost-danger btn-icon btn-sm delete-step-btn" data-step-id="{{ $step->id }}" title="{{ __('Delete') }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            @if(!$loop->last)
            <div class="wf-connector"></div>
            @endif
            @endforeach
        </div>
    </div>
</div>