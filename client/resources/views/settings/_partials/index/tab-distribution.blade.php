<div class="tab-pane" id="tab-distribution">
                <form action="{{ route('settings.updateDistribution') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">{{ ($businessMode ?? 'wholesale') === 'realestate' ? __('Lead Routing Method') : __('Lead Distribution Method') }}</label>
                            <select name="distribution_method" class="form-select" id="distribution-method">
                                @foreach(['round_robin' => __('Round Robin'), 'shark_tank' => __('Shark Tank'), 'hybrid' => __('Hybrid'), 'ai_smart' => __('AI Smart Routing')] as $val => $label)
                                    <option value="{{ $val }}" {{ ($tenant->distribution_method ?? 'round_robin') === $val ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                            <small class="text-secondary">
                                <strong>{{ __('Round Robin') }}</strong>: {{ __('Auto-assign leads evenly.') }}<br>
                                <strong>{{ __('Shark Tank') }}</strong>: {{ __('Broadcast to all agents; first claim wins.') }}<br>
                                <strong>{{ __('Hybrid') }}</strong>: {{ __('Broadcast first, auto-assign after claim window expires.') }}<br>
                                <strong>{{ __('AI Smart Routing') }}</strong>: {{ __('AI analyzes agent workload and expertise for optimal assignment (requires AI).') }}
                            </small>
                        </div>
                        <div class="col-md-6" id="claim-window-group">
                            <label class="form-label">{{ __('Claim Window (minutes)') }}</label>
                            <input type="number" name="claim_window_minutes" class="form-control" min="1" max="30" value="{{ $tenant->claim_window_minutes ?? 3 }}">
                            <small class="text-secondary">{{ __('How long agents have to claim a lead in Shark Tank / Hybrid mode.') }}</small>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-check">
                            <input type="hidden" name="timezone_restriction_enabled" value="0">
                            <input type="checkbox" name="timezone_restriction_enabled" value="1" class="form-check-input" {{ $tenant->timezone_restriction_enabled ? 'checked' : '' }}>
                            <span class="form-check-label">{{ __('Enable timezone-based lead routing') }}</span>
                        </label>
                        <small class="text-secondary d-block">{{ __("When enabled, leads are routed to agents matching the lead's timezone.") }}</small>
                    </div>
                    <button type="submit" class="btn btn-primary">{{ $businessMode === 'realestate' ? __('Save Routing Settings') : __('Save Distribution Settings') }}</button>
                </form>
            </div>