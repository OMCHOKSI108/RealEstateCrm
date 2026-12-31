<div id="delay-config" class="step-type-config" style="display:none;">
                    <div class="row align-items-end">
                        <div class="col-md-4 mb-3">
                            <label class="form-label required">{{ __('Wait for') }}</label>
                            <input type="number" id="delay-amount" class="form-control" value="1" min="1">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label required">{{ __('Unit') }}</label>
                            <select id="delay-unit" class="form-select">
                                <option value="minutes">{{ __('Minutes') }}</option>
                                <option value="hours" selected>{{ __('Hours') }}</option>
                                <option value="days">{{ __('Days') }}</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <span class="text-muted" id="delay-preview">= 60 {{ __('minutes') }}</span>
                        </div>
                    </div>
                </div>