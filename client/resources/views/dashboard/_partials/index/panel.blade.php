<div class="d-flex justify-content-end mb-3">
    <div class="dropdown">
        <button class="btn btn-ghost-secondary btn-sm" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-label="{{ __('Customize Dashboard') }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10.325 4.317c.426 -1.756 2.924 -1.756 3.35 0a1.724 1.724 0 0 0 2.573 1.066c1.543 -.94 3.31 .826 2.37 2.37a1.724 1.724 0 0 0 1.066 2.573c1.756 .426 1.756 2.924 0 3.35a1.724 1.724 0 0 0 -1.066 2.573c.94 1.543 -.826 3.31 -2.37 2.37a1.724 1.724 0 0 0 -2.573 1.066c-.426 1.756 -2.924 1.756 -3.35 0a1.724 1.724 0 0 0 -2.573 -1.066c-1.543 .94 -3.31 -.826 -2.37 -2.37a1.724 1.724 0 0 0 -1.066 -2.573c-1.756 -.426 -1.756 -2.924 0 -3.35a1.724 1.724 0 0 0 1.066 -2.573c-.94 -1.543 .826 -3.31 2.37 -2.37a1.724 1.724 0 0 0 2.573 -1.066z"/><circle cx="12" cy="12" r="3"/></svg>
            {{ __('Customize') }}
        </button>
        <div class="dropdown-menu dropdown-menu-end" style="min-width: 220px;">
            <h6 class="dropdown-header">{{ __('Show Widgets') }}</h6>
            <label class="dropdown-item d-flex align-items-center gap-2">
                <input type="checkbox" class="form-check-input m-0" data-widget="kpi-cards" {{ in_array('kpi_cards', $activeWidgets) ? 'checked' : '' }}> {{ __('KPI Cards') }}
            </label>
            <label class="dropdown-item d-flex align-items-center gap-2">
                <input type="checkbox" class="form-check-input m-0" data-widget="charts-row" {{ in_array('charts_row', $activeWidgets) ? 'checked' : '' }}> {{ __('Charts') }}
            </label>
            <label class="dropdown-item d-flex align-items-center gap-2">
                <input type="checkbox" class="form-check-input m-0" data-widget="pipeline-recent-tasks" {{ in_array('pipeline_recent_tasks', $activeWidgets) ? 'checked' : '' }}> {{ __('Pipeline & Recent') }}
            </label>
            <label class="dropdown-item d-flex align-items-center gap-2">
                <input type="checkbox" class="form-check-input m-0" data-widget="goals" {{ in_array('goals', $activeWidgets) ? 'checked' : '' }}> {{ __('Goals') }}
            </label>
            @if(auth()->user()->isAdmin())
            <label class="dropdown-item d-flex align-items-center gap-2">
                <input type="checkbox" class="form-check-input m-0" data-widget="roi-bottleneck" {{ in_array('roi_bottleneck', $activeWidgets) ? 'checked' : '' }}> {{ __('ROI & Bottleneck') }}
            </label>
            <label class="dropdown-item d-flex align-items-center gap-2">
                <input type="checkbox" class="form-check-input m-0" data-widget="team-leaderboard" {{ in_array('team_leaderboard', $activeWidgets) ? 'checked' : '' }}> {{ __('Team Leaderboard') }}
            </label>
            @endif
            @if(auth()->user()->isAdmin() && auth()->user()->tenant->ai_enabled)
            <label class="dropdown-item d-flex align-items-center gap-2">
                <input type="checkbox" class="form-check-input m-0" data-widget="ai-digest" {{ in_array('ai_digest', $activeWidgets) ? 'checked' : '' }}> {{ __('AI Weekly Digest') }}
            </label>
            @endif
            @if(auth()->user()->tenant->ai_enabled && !auth()->user()->isFieldScout())
            <label class="dropdown-item d-flex align-items-center gap-2">
                <input type="checkbox" class="form-check-input m-0" data-widget="pipeline-health" {{ in_array('pipeline_health', $activeWidgets) ? 'checked' : '' }}> {{ __('Pipeline Health') }}
            </label>
            @endif
        </div>
    </div>
</div>