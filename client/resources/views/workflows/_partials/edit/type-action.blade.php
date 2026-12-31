<div class="mb-3">
                    <label class="form-label required">{{ __('Step Type') }}</label>
                    <div class="btn-group w-100" role="group">
                        <input type="radio" class="btn-check" name="step_type" id="type-action" value="action" checked>
                        <label class="btn btn-outline-primary" for="type-action">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M13 3l0 7l6 0l-8 11l0 -7l-6 0l8 -11"/></svg>
                            {{ __('Action') }}
                        </label>
                        <input type="radio" class="btn-check" name="step_type" id="type-condition" value="condition">
                        <label class="btn btn-outline-warning" for="type-condition">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M7 18m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"/><path d="M7 6m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"/><path d="M17 6m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"/><path d="M7 8l0 8"/><path d="M9 18h6a2 2 0 0 0 2 -2v-5"/><path d="M14 14l3 -3l3 3"/></svg>
                            {{ __('Condition') }}
                        </label>
                        <input type="radio" class="btn-check" name="step_type" id="type-delay" value="delay">
                        <label class="btn btn-outline-info" for="type-delay">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 15"/></svg>
                            {{ __('Delay') }}
                        </label>
                    </div>
                </div>