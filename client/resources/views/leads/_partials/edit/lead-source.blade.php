<div class="card mb-3">
        <div class="card-header">
            <h3 class="card-title">{{ ($businessMode ?? 'wholesale') === 'realestate' ? __('Lead Details') : __('Lead Classification') }}</h3>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label required">{{ __('Lead Source') }}</label>
                    <select name="lead_source" class="form-select" required>
                        @foreach(\App\Services\CustomFieldService::getOptions('lead_source') as $val => $label)
                            <option value="{{ $val }}" {{ old('lead_source', $lead->lead_source) == $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label required">{{ __('Status') }}</label>
                    <select name="status" class="form-select" required>
                        @foreach(\App\Services\CustomFieldService::getOptions('lead_status') as $val => $label)
                            <option value="{{ $val }}" {{ old('status', $lead->status) == $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label required">{{ __('Temperature') }}</label>
                    <select name="temperature" class="form-select" required>
                        @foreach(['hot' => __('Hot'), 'warm' => __('Warm'), 'cold' => __('Cold')] as $val => $label)
                            <option value="{{ $val }}" {{ old('temperature', $lead->temperature) == $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label required">{{ __('Assigned Agent') }}</label>
                    <select name="agent_id" class="form-select" required>
                        <option value="">{{ __('Select an agent...') }}</option>
                        @foreach($agents as $agent)
                            <option value="{{ $agent->id }}" {{ old('agent_id', $lead->agent_id) == $agent->id ? 'selected' : '' }}>
                                {{ $agent->name }}{{ $agent->is_active ? '' : ' (' . __('inactive') . ')' }}
                            </option>
                        @endforeach
                    </select>
                    @if($agents->isEmpty())
                        <small class="form-hint text-danger">
                            {{ __('No one in your team can be assigned leads yet. Add a team member under Settings > Team.') }}
                        </small>
                    @endif
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <label class="form-check mb-0">
                        <input type="hidden" name="do_not_contact" value="0">
                        <input type="checkbox" name="do_not_contact" value="1" class="form-check-input" {{ old('do_not_contact', $lead->do_not_contact) ? 'checked' : '' }}>
                        <span class="form-check-label">{{ __('Do Not Contact') }}</span>
                    </label>
                </div>
                @if(($businessMode ?? 'wholesale') === 'realestate')
                <div class="col-md-4">
                    <label class="form-label">{{ __('Contact Type') }}</label>
                    <select name="contact_type" class="form-select">
                        <option value="">{{ __('— Select —') }}</option>
                        @foreach(['seller_lead' => __('Seller Lead'), 'buyer_lead' => __('Buyer Lead'), 'active_client' => __('Active Client'), 'past_client' => __('Past Client')] as $val => $label)
                            <option value="{{ $val }}" {{ old('contact_type', $lead->contact_type) == $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                @endif
            </div>
            @if(($businessMode ?? 'wholesale') === 'wholesale' && ($lead->motivation_score || $lead->ai_motivation_score !== null))
            <div class="row">
                <div class="col-md-8">
                    <div class="text-secondary" style="font-size:13px;">
                        <strong>{{ __('Motivation Scores') }}:</strong>
                        @php $ms = $lead->motivation_score ?? 0; @endphp
                        <span class="badge {{ $ms >= 70 ? 'bg-green-lt' : ($ms >= 40 ? 'bg-yellow-lt' : 'bg-secondary-lt') }}">{{ __('System') }}: {{ $ms }}/100</span>
                        @if($lead->ai_motivation_score !== null)
                            <span class="badge bg-purple-lt ms-1">{{ __('AI') }}: {{ $lead->ai_motivation_score }}/100</span>
                        @endif
                        <span class="text-muted ms-1">— {{ __('auto-calculated, not editable') }}</span>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>