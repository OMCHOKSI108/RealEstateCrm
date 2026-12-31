<div class="card mb-3">
            <div class="card-header">
                <h3 class="card-title">{{ __('Tasks') }}</h3>
                @if(auth()->user()->tenant->ai_enabled)
                <div class="card-actions">
                    <button type="button" class="btn btn-outline-purple btn-sm" id="ai-suggest-tasks-btn">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-sparkles" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M16 18a2 2 0 0 1 2 2a2 2 0 0 1 2 -2a2 2 0 0 1 -2 -2a2 2 0 0 1 -2 2zm0 -12a2 2 0 0 1 2 2a2 2 0 0 1 2 -2a2 2 0 0 1 -2 -2a2 2 0 0 1 -2 2zm-7 12a6 6 0 0 1 6 -6a6 6 0 0 1 -6 -6a6 6 0 0 1 -6 6a6 6 0 0 1 6 6z"/></svg>
                        {{ __('AI Suggest') }}
                    </button>
                </div>
                @endif
            </div>
            <div id="ai-task-suggestions" class="card-body py-2" style="display:none;">
                <div id="ai-task-suggestions-loading" class="text-center py-2">
                    <div class="spinner-border spinner-border-sm text-purple" role="status"></div>
                    <span class="text-secondary ms-2" style="font-size:13px;">{{ __('AI is analyzing...') }}</span>
                </div>
                <div id="ai-task-suggestions-list"></div>
            </div>
            <div class="list-group list-group-flush">
                @forelse($lead->tasks->sortBy('due_date') as $task)
                <div class="list-group-item">
                    <div class="d-flex align-items-center">
                        <div class="me-2">
                            <button class="btn btn-sm {{ $task->is_completed ? 'btn-success' : ($task->is_overdue ? 'btn-danger' : 'btn-outline-secondary') }} task-toggle"
                                    data-task-id="{{ $task->id }}">
                                {{ $task->is_completed ? __('Done') : ($task->is_overdue ? __('Overdue') : __('To Do')) }}
                            </button>
                        </div>
                        <div class="flex-fill">
                            <div class="{{ $task->is_completed ? 'text-decoration-line-through text-secondary' : '' }}">
                                {{ $task->title }}
                            </div>
                            <small class="{{ $task->is_overdue ? 'text-danger' : 'text-secondary' }}">
                                {{ __('Due') }}: {{ $task->due_date->format('M d, Y') }}
                            </small>
                        </div>
                        <button type="button" class="btn btn-sm btn-ghost-danger task-delete-btn ms-1" data-task-id="{{ $task->id }}" title="{{ __('Delete task') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><line x1="4" y1="7" x2="20" y2="7"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/><path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"/><path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"/></svg>
                        </button>
                    </div>
                </div>
                @empty
                <div class="list-group-item text-secondary">{{ __('No tasks yet.') }}</div>
                @endforelse
            </div>
        </div>