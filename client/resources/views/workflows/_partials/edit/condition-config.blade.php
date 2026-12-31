<div id="condition-config" class="step-type-config" style="display:none;">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label required">{{ __('Field') }}</label>
                            <input type="text" id="condition-field" class="form-control" placeholder="{{ __('e.g., status, temperature, motivation_score') }}">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label required">{{ __('Operator') }}</label>
                            <select id="condition-operator" class="form-select">
                                @foreach($conditionOperators as $value => $label)
                                    <option value="{{ $value }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">{{ __('Value') }}</label>
                            <input type="text" id="condition-value" class="form-control" placeholder="{{ __('e.g., hot, new') }}">
                        </div>
                    </div>
                    @if($workflow->steps->count() > 0)
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ __('If Yes, go to step') }}</label>
                            <select id="condition-next-step" class="form-select">
                                <option value="">{{ __('Continue to next') }}</option>
                                @foreach($workflow->steps as $s)
                                    <option value="{{ $s->id }}">{{ __('Step :n', ['n' => $s->position]) }}: {{ \Illuminate\Support\Str::limit($s->summary, 30) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ __('If No, go to step') }}</label>
                            <select id="condition-alt-step" class="form-select">
                                <option value="">{{ __('Skip / End') }}</option>
                                @foreach($workflow->steps as $s)
                                    <option value="{{ $s->id }}">{{ __('Step :n', ['n' => $s->position]) }}: {{ \Illuminate\Support\Str::limit($s->summary, 30) }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    @endif
                </div>