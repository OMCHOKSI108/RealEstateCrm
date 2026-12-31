<div id="action-config" class="step-type-config">
                    <div class="mb-3">
                        <label class="form-label required">{{ __('Action') }}</label>
                        <select id="action-type-select" class="form-select">
                            @foreach($actionTypes as $value => $label)
                                <option value="{{ $value }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Dynamic action config fields --}}
                    <div id="action-fields">
                        {{-- send_email --}}
                        <div class="action-field-group" data-action="send_email">
                            <div class="mb-3">
                                <label class="form-label">{{ __('To (email)') }}</label>
                                <input type="text" class="form-control" data-config="to" placeholder="{{ __('Leave blank to use model email') }}">
                                <small class="text-muted">{{ __('Supports merge fields: {{email}}') }}</small>
                            </div>
                            <div class="mb-3">
                                <label class="form-label required">{{ __('Subject') }}</label>
                                <input type="text" class="form-control" data-config="subject" placeholder="{{ __('e.g., Follow-up on your property at {{property.address}}') }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label required">{{ __('Body') }}</label>
                                <textarea class="form-control" data-config="body" rows="4" placeholder="{{ __('Email body with merge fields...') }}"></textarea>
                            </div>
                        </div>

                        {{-- send_sms --}}
                        <div class="action-field-group" data-action="send_sms" style="display:none;">
                            <div class="mb-3">
                                <label class="form-label">{{ __('To (phone)') }}</label>
                                <input type="text" class="form-control" data-config="to" placeholder="{{ __('Leave blank to use model phone') }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label required">{{ __('Message') }}</label>
                                <textarea class="form-control" data-config="message" rows="3" placeholder="{{ __('SMS message with merge fields...') }}"></textarea>
                            </div>
                        </div>

                        {{-- create_task --}}
                        <div class="action-field-group" data-action="create_task" style="display:none;">
                            <div class="mb-3">
                                <label class="form-label required">{{ __('Task Title') }}</label>
                                <input type="text" class="form-control" data-config="title" placeholder="{{ __('e.g., Follow up with {{first_name}}') }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">{{ __('Description') }}</label>
                                <textarea class="form-control" data-config="description" rows="2"></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">{{ __('Due in (days)') }}</label>
                                <input type="number" class="form-control" data-config="due_in_days" value="1" min="1" style="max-width: 150px;">
                            </div>
                        </div>

                        {{-- update_field --}}
                        <div class="action-field-group" data-action="update_field" style="display:none;">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label required">{{ __('Field Name') }}</label>
                                    <input type="text" class="form-control" data-config="field" placeholder="{{ __('e.g., status, temperature') }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label required">{{ __('New Value') }}</label>
                                    <input type="text" class="form-control" data-config="value" placeholder="{{ __('e.g., contacted, hot') }}">
                                </div>
                            </div>
                        </div>

                        {{-- assign_agent --}}
                        <div class="action-field-group" data-action="assign_agent" style="display:none;">
                            <div class="mb-3">
                                <label class="form-label required">{{ __('Agent') }}</label>
                                <select class="form-select" data-config="agent_id">
                                    <option value="">{{ __('Select agent...') }}</option>
                                    @foreach($agents as $agent)
                                        <option value="{{ $agent->id }}">{{ $agent->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        {{-- add_tag --}}
                        <div class="action-field-group" data-action="add_tag" style="display:none;">
                            <div class="mb-3">
                                <label class="form-label required">{{ __('Tag Name') }}</label>
                                <input type="text" class="form-control" data-config="tag_name" placeholder="{{ __('e.g., hot-lead, follow-up') }}">
                                <small class="text-muted">{{ __('Tag will be created if it does not exist.') }}</small>
                            </div>
                        </div>

                        {{-- notify_user --}}
                        <div class="action-field-group" data-action="notify_user" style="display:none;">
                            <div class="mb-3">
                                <label class="form-label">{{ __('User') }}</label>
                                <select class="form-select" data-config="user_id">
                                    <option value="">{{ __('Assigned agent (default)') }}</option>
                                    @foreach($agents as $agent)
                                        <option value="{{ $agent->id }}">{{ $agent->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">{{ __('Notification Message') }}</label>
                                <textarea class="form-control" data-config="message" rows="2" placeholder="{{ __('e.g., New hot lead: {{first_name}} {{last_name}}') }}"></textarea>
                            </div>
                        </div>

                        {{-- webhook --}}
                        <div class="action-field-group" data-action="webhook" style="display:none;">
                            <div class="mb-3">
                                <label class="form-label required">{{ __('Webhook URL') }}</label>
                                <input type="url" class="form-control" data-config="url" placeholder="https://example.com/webhook">
                            </div>
                        </div>

                        {{-- ai_qualify_lead --}}
                        <div class="action-field-group" data-action="ai_qualify_lead" style="display:none;">
                            <div class="alert alert-info">
                                <div class="d-flex">
                                    <div>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M16 18a2 2 0 0 1 2 2a2 2 0 0 1 2 -2a2 2 0 0 1 -2 -2a2 2 0 0 1 -2 2zm0 -12a2 2 0 0 1 2 2a2 2 0 0 1 2 -2a2 2 0 0 1 -2 -2a2 2 0 0 1 -2 2zm-7 12a6 6 0 0 1 6 -6a6 6 0 0 1 -6 -6a6 6 0 0 1 -6 6a6 6 0 0 1 6 6z"/></svg>
                                    </div>
                                    <div>
                                        <h4 class="alert-title">{{ __('AI Lead Qualification') }}</h4>
                                        <div class="text-secondary">{{ __('This action uses AI to automatically analyze the lead and set its temperature (hot/warm/cold) based on available data, property info, and distress signals. No additional configuration needed. Requires AI to be enabled in Settings.') }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>