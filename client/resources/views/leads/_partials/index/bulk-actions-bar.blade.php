<div class="card-body border-bottom py-2" id="bulk-actions-bar" style="display: none;">
        <form method="POST" action="{{ route('leads.bulkAction') }}" id="bulk-form">
            @csrf
            <div class="d-flex align-items-center gap-2">
                <span id="selected-count" class="fw-bold text-muted">0</span>
                <span class="text-muted">{{ __('selected') }}</span>
                <div class="ms-3 d-flex gap-2">
                    @if(!auth()->user()->isAgent())
                    <div class="d-flex align-items-center gap-1">
                        <select name="agent_id" class="form-select form-select-sm" style="width:auto;">
                            <option value="">{{ __('Assign to...') }}</option>
                            @foreach($agents as $agent)
                                <option value="{{ $agent->id }}">{{ $agent->name }}</option>
                            @endforeach
                        </select>
                        <button type="submit" name="action" value="assign" class="btn btn-sm btn-outline-primary">{{ __('Assign') }}</button>
                    </div>
                    @endif
                    <div class="d-flex align-items-center gap-1">
                        <select name="status" class="form-select form-select-sm" style="width:auto;">
                            <option value="">{{ __('Set status...') }}</option>
                            @foreach(\App\Services\CustomFieldService::getOptions('lead_status') as $val => $label)
                                <option value="{{ $val }}">{{ $label }}</option>
                            @endforeach
                        </select>
                        <button type="submit" name="action" value="status" class="btn btn-sm btn-outline-warning">{{ __('Update') }}</button>
                    </div>
                    <button type="submit" name="action" value="delete" class="btn btn-sm btn-outline-danger" onclick="return confirm('{{ __('Delete selected leads?') }}')">{{ __('Delete') }}</button>
                </div>
            </div>
        </form>
    </div>