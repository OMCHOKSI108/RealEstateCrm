<div class="tab-pane" id="tab-compliance">
                <div class="row row-cards">
                    <div class="col-md-6">
                        <h4 class="mb-3">{{ __('Do Not Contact List') }}</h4>
                        <p class="text-secondary">{{ __('Manage your tenant-wide DNC registry. Leads matching a DNC entry will be flagged and outreach actions blocked.') }}</p>
                        <a href="{{ route('dnc.index') }}" class="btn btn-outline-primary">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="12" cy="12" r="9"/><line x1="5.7" y1="5.7" x2="18.3" y2="18.3"/></svg>
                            {{ __('Manage DNC List') }}
                        </a>
                    </div>
                    <div class="col-md-6">
                        <h4 class="mb-3">{{ __('Timezone Call Restrictions') }}</h4>
                        <p class="text-secondary">{{ __('When enabled, the system restricts outreach actions (calls and SMS) to permitted hours (8 AM - 9 PM) in the lead\'s local timezone.') }}</p>
                        <form action="{{ route('settings.updateDistribution') }}" method="POST">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="distribution_method" value="{{ $tenant->distribution_method ?? 'round_robin' }}">
                            <input type="hidden" name="claim_window_minutes" value="{{ $tenant->claim_window_minutes ?? 3 }}">
                            <label class="form-check">
                                <input type="hidden" name="timezone_restriction_enabled" value="0">
                                <input type="checkbox" name="timezone_restriction_enabled" value="1" class="form-check-input" {{ $tenant->timezone_restriction_enabled ? 'checked' : '' }}>
                                <span class="form-check-label">{{ __('Enable') }} {{ Fmt::complianceLawName() }} {{ __('timezone call restrictions (8am-9pm in lead\'s timezone)') }}</span>
                            </label>
                            <button type="submit" class="btn btn-primary mt-2">{{ __('Save') }}</button>
                        </form>
                    </div>
                </div>
            </div>