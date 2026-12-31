<div class="card mb-3">
    <div class="card-header">
        <h3 class="card-title">{{ __('Workflow Details') }}</h3>
        <div class="card-actions">
            <a href="{{ route('workflows.logs', $workflow) }}" class="btn btn-outline-secondary btn-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 12h8"/><path d="M4 18h8"/><path d="M4 6h16"/><path d="M16 12l4 4l-4 4"/></svg>
                {{ __('Run Logs') }}
            </a>
        </div>
    </div>
    <div class="card-body">
        <form action="{{ route('workflows.update', $workflow) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label required">{{ __('Name') }}</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name', $workflow->name) }}" required>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label required">{{ __('Trigger') }}</label>
                    <select name="trigger_type" id="trigger-type" class="form-select @error('trigger_type') is-invalid @enderror" required>
                        @foreach($triggerTypes as $value => $label)
                            <option value="{{ $value }}" {{ old('trigger_type', $workflow->trigger_type) === $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('trigger_type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">{{ __('Status') }}</label>
                    <div class="pt-1">
                        <label class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="workflow-active-toggle" {{ $workflow->is_active ? 'checked' : '' }}>
                            <span class="form-check-label" id="workflow-status-label">{{ $workflow->is_active ? __('Active') : __('Inactive') }}</span>
                        </label>
                    </div>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-8">
                    <label class="form-label">{{ __('Description') }}</label>
                    <textarea name="description" class="form-control" rows="2">{{ old('description', $workflow->description) }}</textarea>
                </div>
                <div class="col-md-4">
                    {{-- Trigger Config: Status --}}
                    <div id="config-status" class="trigger-config" style="display:none;">
                        <label class="form-label">{{ __('Target Status') }}</label>
                        <select name="trigger_config[status]" class="form-select">
                            <option value="">{{ __('Any') }}</option>
                            @foreach($leadStatuses as $slug => $label)
                                <option value="{{ $slug }}" {{ ($workflow->trigger_config['status'] ?? '') === $slug ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    {{-- Trigger Config: Stage --}}
                    <div id="config-stage" class="trigger-config" style="display:none;">
                        <label class="form-label">{{ __('Target Stage') }}</label>
                        <select name="trigger_config[stage]" class="form-select">
                            <option value="">{{ __('Any') }}</option>
                            @foreach($dealStages as $slug => $label)
                                <option value="{{ $slug }}" {{ ($workflow->trigger_config['stage'] ?? '') === $slug ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    {{-- Trigger Config: Score --}}
                    <div id="config-threshold" class="trigger-config" style="display:none;">
                        <label class="form-label">{{ __('Score Threshold') }}</label>
                        <input type="number" name="trigger_config[threshold]" class="form-control" min="1" max="100"
                            value="{{ $workflow->trigger_config['threshold'] ?? 70 }}">
                    </div>
                </div>
            </div>

            <div class="text-end">
                <button type="submit" class="btn btn-primary">{{ __('Save Details') }}</button>
            </div>
        </form>
    </div>
</div>